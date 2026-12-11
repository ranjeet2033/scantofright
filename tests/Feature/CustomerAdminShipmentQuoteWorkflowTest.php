<?php

namespace Tests\Feature;

use App\Mail\NewQuoteNotificationMail;
use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use App\Support\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CustomerAdminShipmentQuoteWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(): User
    {
        return User::create([
            'name' => 'Rohan Mehta',
            'email' => 'rohan@example.com',
            'phone' => '+919876543210',
            'country' => 'India',
            'password' => bcrypt('Password123!'),
            'role' => 'customer',
            'status' => 'active',
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Ops',
            'email' => 'admin@example.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_full_quote_to_shipment_and_admin_tracking_lifecycle(): void
    {
        $customer = $this->createCustomer();
        $admin = $this->createAdmin();

        // 1. Customer submits a quote request
        $quoteResponse = $this->actingAs($customer)->post(route('customer.quote.store'), [
            'origin_city' => 'Mumbai',
            'origin_country' => 'India',
            'destination_city' => 'Dubai',
            'destination_country' => 'United Arab Emirates',
            'mode' => 'Air Freight',
            'sea_weight' => '150',
            'cargo_value' => '120000',
            'ideal_freight' => '22000',
            'description' => 'Urgent electronics shipment',
        ]);

        $quoteResponse->assertRedirect(route('customer.quotes.index'));
        $quote = Quote::where('user_id', $customer->id)->first();
        $this->assertNotNull($quote);
        $this->assertSame('Pending Review', $quote->status);
        $this->assertSame('Mumbai, India', $quote->origin);
        $this->assertSame('Dubai, United Arab Emirates', $quote->destination);

        // 2. Admin views quote list and edit page
        $this->actingAs($admin)->get(route('admin.quotes.index'))
            ->assertStatus(200)
            ->assertSee($quote->id)
            ->assertSee('Mumbai, India');

        $this->actingAs($admin)->get(route('admin.quotes.edit', $quote->id))
            ->assertStatus(200)
            ->assertSee($quote->id);

        // 3. Admin assigns freight price and sends quote
        $updateQuoteRes = $this->actingAs($admin)->post(route('admin.quotes.update', $quote->id), [
            'price' => '25000',
            'status' => 'Quoted',
            'admin_notes' => 'Express air cargo via DXB hub.',
        ]);

        $updateQuoteRes->assertRedirect(route('admin.quotes.index'));
        $quote->refresh();
        $this->assertSame('Quoted', $quote->status);
        $this->assertEquals(25000.0, (float) $quote->price);

        // 4. Customer sees quoted price and accepts the quote
        $this->actingAs($customer)->get(route('customer.quotes.index'))
            ->assertStatus(200)
            ->assertSee('25,000');

        $acceptRes = $this->actingAs($customer)->post(route('customer.quotes.accept', $quote->id));
        $acceptRes->assertRedirect(route('customer.shipments'));

        $quote->refresh();
        $this->assertSame('Accepted', $quote->status);

        // 5. Shipment is created and visible in both Customer & Admin panels
        $shipment = Shipment::where('user_id', $customer->id)->first();
        $this->assertNotNull($shipment);
        $this->assertSame('Pending', $shipment->status);
        $this->assertSame('Mumbai, India', $shipment->origin);
        $this->assertSame('Dubai, United Arab Emirates', $shipment->destination);

        $this->actingAs($customer)->get(route('customer.shipments'))
            ->assertStatus(200)
            ->assertSee($shipment->id);

        $this->actingAs($admin)->get(route('admin.shipments.index'))
            ->assertStatus(200)
            ->assertSee($shipment->id)
            ->assertSee($customer->name);

        // 6. Admin edits & updates shipment status to In Transit
        $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment->id))
            ->assertStatus(200)
            ->assertSee($shipment->id);

        $updateShipRes = $this->actingAs($admin)->post(route('admin.shipments.update', $shipment->id), [
            'status' => 'In Transit',
            'driver' => 'John Doe',
            'progress' => 65,
        ]);
        $updateShipRes->assertRedirect(route('admin.shipments.index'));

        $shipment->refresh();
        $this->assertSame('In Transit', $shipment->status);
        $this->assertSame('John Doe', $shipment->driver);
        $this->assertEquals(65, (int) $shipment->progress);

        // 7. Admin & Customer track pages show updated shipment
        $this->actingAs($admin)->get(route('admin.shipments.track', ['tracking_num' => $shipment->tracking_num]))
            ->assertStatus(200)
            ->assertSee('In Transit');

        $this->actingAs($customer)->get(route('customer.track', ['tracking_num' => $shipment->tracking_num]))
            ->assertStatus(200)
            ->assertSee('In Transit')
            ->assertSee('Mumbai, India');
    }

    public function test_customer_direct_shipment_booking_syncs_with_admin_and_dashboard(): void
    {
        $customer = $this->createCustomer();
        $admin = $this->createAdmin();

        $bookRes = $this->actingAs($customer)->post(route('customer.shipments.store'), [
            'origin' => 'Delhi, India',
            'destination' => 'London, UK',
            'weight' => '45',
            'length' => '50',
            'width' => '40',
            'height' => '30',
            'type' => 'Sea Freight',
            'cargo_value' => '80000',
        ]);

        $bookRes->assertRedirect(route('customer.shipments'));
        $shipment = Shipment::where('user_id', $customer->id)->first();
        $this->assertNotNull($shipment);
        $this->assertSame('Delhi, India', $shipment->origin);
        $this->assertSame('London, UK', $shipment->destination);

        // Admin marks it Delivered
        $this->actingAs($admin)->post(route('admin.shipments.update', $shipment->id), [
            'status' => 'Delivered',
        ])->assertRedirect(route('admin.shipments.index'));

        $shipment->refresh();
        $this->assertSame('Delivered', $shipment->status);
        $this->assertEquals(100, (int) $shipment->progress);

        // Customer dashboard renders updated count cleanly
        $this->actingAs($customer)->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee($shipment->id);

        // Admin dashboard renders cleanly
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Overview');
    }

    public function test_customer_can_reject_quoted_request_without_creating_shipment(): void
    {
        $customer = $this->createCustomer();
        $admin = $this->createAdmin();

        $this->actingAs($customer)->post(route('customer.quote.store'), [
            'origin_city' => 'Pune',
            'origin_country' => 'India',
            'destination_city' => 'Singapore',
            'destination_country' => 'Singapore',
            'mode' => 'Sea Freight',
            'weight' => '200',
        ]);

        $quote = Quote::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.quotes.update', $quote->id), [
            'price' => '55000',
            'status' => 'Quoted',
        ]);

        $this->actingAs($customer)->post(route('customer.quotes.reject', $quote->id))
            ->assertRedirect();

        $quote->refresh();
        $this->assertSame('Rejected', $quote->status);
        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_admin_can_configure_quote_notification_email_and_customer_quote_sends_mail_to_it(): void
    {
        Mail::fake();
        $customer = $this->createCustomer();
        $admin = $this->createAdmin();

        $originalSettings = is_file(SystemSettings::path()) ? file_get_contents(SystemSettings::path()) : null;

        try {
            // 1. Admin configures quote notification email in System Settings
            $this->actingAs($admin)->post(route('admin.system.settings.update'), [
                'company_name' => 'Scan2Freight Test Co',
                'tax_id' => '03AAACS2349F1Z2',
                'email' => 'support@scan2freight.com',
                'quote_notification_email' => 'quotes-desk@scan2freight.com',
                'phone' => '+91 98765 43210',
                'website' => 'https://www.scan2freight.com',
                'address' => 'Ludhiana Hub',
            ])->assertSessionHas('success');

            $this->actingAs($admin)->get(route('admin.system.settings'))
                ->assertStatus(200)
                ->assertSee('quotes-desk@scan2freight.com');

            // 2. Customer submits a quote -> verify email sent to quotes-desk@scan2freight.com
            $this->actingAs($customer)->post(route('customer.quote.store'), [
                'origin_city' => 'Chennai',
                'origin_country' => 'India',
                'destination_city' => 'Rotterdam',
                'destination_country' => 'Netherlands',
                'mode' => 'Sea Freight',
                'sea_weight' => '500',
            ])->assertRedirect(route('customer.quotes.index'));

            Mail::assertSent(NewQuoteNotificationMail::class, function (NewQuoteNotificationMail $mail) {
                return $mail->hasTo('quotes-desk@scan2freight.com')
                    && $mail->quote->origin === 'Chennai, India';
            });
        } finally {
            if ($originalSettings !== null) {
                file_put_contents(SystemSettings::path(), $originalSettings);
            } elseif (is_file(SystemSettings::path())) {
                unlink(SystemSettings::path());
            }
        }
    }

    public function test_admin_can_assign_8_itemized_usd_charges_and_customer_sees_breakdown(): void
    {
        $customer = $this->createCustomer();
        $admin = $this->createAdmin();

        $this->actingAs($customer)->post(route('customer.quote.store'), [
            'origin_city' => 'Mumbai',
            'origin_country' => 'India',
            'destination_city' => 'New York',
            'destination_country' => 'United States of America',
            'mode' => 'Sea Freight',
            'sea_weight' => '1000',
        ]);

        $quote = Quote::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.quotes.update', $quote->id), [
            'pickup_charges' => '150',
            'custom_clearance_charges' => '120',
            'freight_charges' => '1800',
            'origin_port_charges' => '95',
            'destination_port_charges' => '210',
            'destination_custom_clearance_charges' => '140',
            'taxes_and_duties' => '325',
            'delivery_charges' => '160',
            'status' => 'Quoted',
            'admin_notes' => 'All-inclusive door-to-door USD rate.',
        ])->assertRedirect(route('admin.quotes.index'));

        $quote->refresh();
        // 150 + 120 + 1800 + 95 + 210 + 140 + 325 + 160 = 3000.00
        $this->assertEquals(3000.00, (float) $quote->price);
        $this->assertIsArray($quote->charge_breakdown);
        $this->assertEquals(210.00, (float) $quote->charge_breakdown['destination_port_charges']);

        $this->actingAs($customer)->get(route('customer.quotes.index'))
            ->assertStatus(200)
            ->assertSee('$3,000.00')
            ->assertSee('1. Pick up charges')
            ->assertSee('5. Destination port charges inclusive of CFS')
            ->assertSee('8. Delivery charges');
    }

    public function test_customer_can_submit_quote_with_optional_fields_left_blank(): void
    {
        $customer = $this->createCustomer();

        $res = $this->actingAs($customer)->post(route('customer.quote.store'), [
            'mode' => 'Air Freight',
            'origin_country' => 'India',
            'origin_city' => 'Mumbai',
            'destination_country' => 'United Arab Emirates',
            'destination_city' => 'Dubai',
            'contact_name' => $customer->name,
            'contact_email' => $customer->email,
            // All optional fields omitted/empty
            'commodity_description' => '',
            'sea_weight' => '',
            'accepted_freight' => '',
            'ideal_freight' => '',
            'description' => '',
            'contact_phone' => '',
            'contact_company' => '',
        ]);

        $res->assertRedirect(route('customer.quotes.index'));
        $this->assertDatabaseHas('quotes', [
            'user_id' => $customer->id,
            'origin' => 'Mumbai, India',
            'destination' => 'Dubai, United Arab Emirates',
            'status' => 'Pending Review',
        ]);
    }
}
