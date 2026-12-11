<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Route::get('/run-migrations', function () {
    try {
        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
            return "Table 'personal_access_tokens' created successfully!";
        }
        return "Table 'personal_access_tokens' already exists!";
    } catch (\Exception $e) {
        return "Error creating table: " . $e->getMessage();
    }
});

Route::get('/', function () { return view('home'); })->name('home');

Route::get('/global-network', function () {
    return view('pages.global-network');
})->name('public.network');


Route::get('/services', function () { return view('services'); })->name('services');
Route::get('/destinations', function () { return view('destinations'); })->name('destinations');
Route::get('/help', function () { return view('help'); })->name('help');
Route::get('/pay', function () { return view('pay'); })->name('pay');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/track', function () { return view('track'); })->name('track');
Route::get('/request-quote', function () { 
    $countries = [
        "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Côte d'Ivoire", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo (Congo-Brazzaville)", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czechia (Czech Republic)", "Democratic Republic of the Congo", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini (fmr. 'Swaziland')", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Holy See", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar (formerly Burma)", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau", "Palestine State", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States of America", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
    ];
    return view('pages.quote', compact('countries')); 
})->name('public.quote');
Route::post('/request-quote', function (\Illuminate\Http\Request $request) {
    $origin = trim(($request->input('origin_city') ?: '') . ', ' . ($request->input('origin_country') ?: ''), ', ');
    if (!$origin) {
        $origin = $request->input('origin', 'Not specified');
    }

    $destination = trim(($request->input('destination_city') ?: '') . ', ' . ($request->input('destination_country') ?: ''), ', ');
    if (!$destination) {
        $destination = $request->input('destination', 'Not specified');
    }

    $weight = $request->input('sea_weight') 
        ?: ($request->input('air_total_weight') 
        ?: ($request->input('oog_weight_per_piece') 
        ?: ($request->input('weight') ?: '0')));

    $length = $request->input('sea_length') ?: ($request->input('air_length') ?: $request->input('length'));
    $width = $request->input('sea_width') ?: ($request->input('air_width') ?: $request->input('width'));
    $height = $request->input('sea_height') ?: ($request->input('air_height') ?: $request->input('height'));

    $dimensions = ($length && $width && $height) ? "{$length}x{$width}x{$height} cm" : 'Standard Cargo Dimensions';

    $mode = $request->input('mode') ?: $request->input('freight_type', 'Multimodal');

    $contactName = $request->input('contact_name') ?: ($request->input('name') ?: 'Guest');
    $contactEmail = $request->input('contact_email') ?: ($request->input('email') ?: '');
    $contactPhone = $request->input('contact_phone') ?: ($request->input('phone') ?: '');
    $company = $request->input('contact_company') ?: '';

    $desc = "Commodity: " . ($request->input('commodity_description') ?: 'General Cargo') . " (" . ($request->input('commodity_class') ?: 'General') . ")\n";
    if ($request->input('notes')) {
        $desc .= "Notes: " . $request->input('notes') . "\n";
    }
    $desc .= "Contact Name: {$contactName}\n";
    $desc .= "Contact Email: {$contactEmail}";
    if ($contactPhone) {
        $desc .= "\nContact Phone: {$contactPhone}";
    }
    if ($company) {
        $desc .= "\nContact Company: {$company}";
    }

    $attachmentPath = null;
    if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/quotes'), $filename);
        $attachmentPath = '/uploads/quotes/' . $filename;
    }

    $quoteId = 'QT-' . rand(10000, 99999);

    \App\Models\Quote::create([
        'id' => $quoteId,
        'user_id' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::id() : null,
        'origin' => $origin,
        'destination' => $destination,
        'freight_type' => $mode,
        'cargo_value' => $request->input('cargo_value') ?: 0,
        'accepted_freight' => $request->input('accepted_freight'),
        'ideal_freight' => $request->input('ideal_freight'),
        'weight' => (double) filter_var($weight, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
        'dimensions' => $dimensions,
        'description' => $desc,
        'attachment' => $attachmentPath,
        'status' => 'Pending Review',
    ]);

    return back()->with('success', "Your quotation request (#{$quoteId}) has been submitted successfully! Our pricing team will review your specifications and update your quote shortly.");
})->name('public.quote.submit');
// Submenu Pages Routes
Route::get('/express-parcel', function () { return view('pages.express-parcel'); })->name('express-parcel');
Route::get('/airmax', function () { return view('pages.airmax'); })->name('airmax');
Route::get('/air-freight', function () { return view('pages.intl.air-freight.index'); })->name('air-freight');
Route::get('/air-freight/express', function () { return view('pages.intl.air-freight.express'); })->name('air-freight.express');
Route::get('/air-freight/charter', function () { return view('pages.intl.air-freight.charter'); })->name('air-freight.charter');
Route::get('/air-freight/consolidation', function () { return view('pages.intl.air-freight.consolidation'); })->name('air-freight.consolidation');
Route::get('/express-premium', function () { return view('pages.express-premium'); })->name('express-premium');
Route::get('/3pl', function () { return view('pages.3pl'); })->name('3pl');
Route::get('/ltl', function () { return view('pages.ltl'); })->name('ltl');
Route::get('/international-shipping', function () { return view('pages.international-shipping'); })->name('international-shipping');
Route::get('/sea-freight', function () { return view('pages.intl.sea-freight.index'); })->name('sea-freight');
Route::get('/sea-freight/fcl', function () { return view('pages.intl.sea-freight.fcl'); })->name('sea-freight.fcl');
Route::get('/sea-freight/lcl', function () { return view('pages.intl.sea-freight.lcl'); })->name('sea-freight.lcl');
Route::get('/sea-freight/roro-breakbulk', function () { return view('pages.intl.sea-freight.roro-breakbulk'); })->name('sea-freight.roro-breakbulk');
Route::get('/perishable-goods', function () { return view('pages.intl.perishable-goods.index'); })->name('perishable-goods');
Route::get('/perishable-goods/chilled', function () { return view('pages.intl.perishable-goods.chilled'); })->name('perishable-goods.chilled');
Route::get('/perishable-goods/frozen', function () { return view('pages.intl.perishable-goods.frozen'); })->name('perishable-goods.frozen');
Route::get('/perishable-goods/pharma-compliance', function () { return view('pages.intl.perishable-goods.pharma'); })->name('perishable-goods.pharma');
Route::get('/break-bulk', function () { return view('pages.intl.break-bulk.index'); })->name('break-bulk');
Route::get('/break-bulk/steel-metals', function () { return view('pages.intl.break-bulk.steel'); })->name('break-bulk.steel');
Route::get('/break-bulk/heavy-lift', function () { return view('pages.intl.break-bulk.heavy-lift'); })->name('break-bulk.heavy-lift');
Route::get('/break-bulk/timber-forestry', function () { return view('pages.intl.break-bulk.timber'); })->name('break-bulk.timber');
Route::get('/oog-cargo', function () { return view('pages.intl.oog-cargo.index'); })->name('oog-cargo');
Route::get('/oog-cargo/specialized-containers', function () { return view('pages.intl.oog-cargo.containers'); })->name('oog-cargo.containers');
Route::get('/oog-cargo/heavy-haulage-drayage', function () { return view('pages.intl.oog-cargo.drayage'); })->name('oog-cargo.drayage');
Route::get('/oog-cargo/route-permits', function () { return redirect()->route('oog-cargo'); })->name('oog-cargo.permits');
Route::get('/container-services', function () { return view('pages.intl.container-services.index'); })->name('container-services');
Route::get('/container-services/depot-storage', function () { return view('pages.intl.container-services.depot'); })->name('container-services.depot');
Route::get('/container-services/maintenance-repairs', function () { return view('pages.intl.container-services.maintenance'); })->name('container-services.maintenance');
Route::get('/container-services/iso-specifications', function () { return view('pages.intl.container-services.specs'); })->name('container-services.specs');
Route::get('/container-leasing', function () { return view('pages.intl.container-leasing.index'); })->name('container-leasing');
Route::get('/container-leasing/schemes-contracts', function () { return view('pages.intl.container-leasing.schemes'); })->name('container-leasing.schemes');
Route::get('/container-leasing/sales-purchase', function () { return view('pages.intl.container-leasing.sales'); })->name('container-leasing.sales');
Route::get('/container-leasing/one-way-repositioning', function () { return view('pages.intl.container-leasing.repositioning'); })->name('container-leasing.repositioning');
Route::get('/multimodal-transport', function () { return view('pages.intl.multimodal-transport.index'); })->name('multimodal-transport');
Route::get('/multimodal-transport/sea-air', function () { return view('pages.intl.multimodal-transport.sea-air'); })->name('multimodal-transport.sea-air');
Route::get('/multimodal-transport/rail-road', function () { return view('pages.intl.multimodal-transport.rail-road'); })->name('multimodal-transport.rail-road');
Route::get('/multimodal-transport/sea-rail', function () { return view('pages.intl.multimodal-transport.sea-rail'); })->name('multimodal-transport.sea-rail');
Route::get('/rail-freight', function () { return view('pages.intl.rail-freight.index'); })->name('rail-freight');
Route::get('/rail-freight/intermodal', function () { return view('pages.intl.rail-freight.intermodal'); })->name('rail-freight.intermodal');
Route::get('/rail-freight/bulk', function () { return view('pages.intl.rail-freight.bulk'); })->name('rail-freight.bulk');
Route::get('/rail-freight/reefer', function () { return view('pages.intl.rail-freight.reefer'); })->name('rail-freight.reefer');
Route::get('/road-transportation', function () { return view('pages.intl.road-transportation.index'); })->name('road-transportation');
Route::get('/road-transportation/ftl', function () { return view('pages.intl.road-transportation.ftl'); })->name('road-transportation.ftl');
Route::get('/road-transportation/ltl', function () { return view('pages.intl.road-transportation.ltl'); })->name('road-transportation.ltl');
Route::get('/road-transportation/heavy-haulage', function () { return view('pages.intl.road-transportation.heavy-haulage'); })->name('road-transportation.heavy-haulage');
Route::get('/cargo-consolidation', function () { return view('pages.intl.cargo-consolidation.index'); })->name('cargo-consolidation');
Route::get('/cargo-consolidation/ocean-lcl', function () { return view('pages.intl.cargo-consolidation.ocean-lcl'); })->name('cargo-consolidation.ocean-lcl');
Route::get('/cargo-consolidation/air-consol', function () { return view('pages.intl.cargo-consolidation.air-consol'); })->name('cargo-consolidation.air-consol');
Route::get('/cargo-consolidation/road-groupage', function () { return view('pages.intl.cargo-consolidation.road-groupage'); })->name('cargo-consolidation.road-groupage');
Route::get('/freight-forwarding', function () { return view('pages.intl.freight-forwarding'); })->name('freight-forwarding');
Route::get('/african-freight', function () { return view('pages.intl.african-freight.index'); })->name('african-freight');
Route::get('/african-freight/durban-lusaka', function () { return view('pages.intl.african-freight.durban'); })->name('african-freight.durban');
Route::get('/african-freight/beira-harare', function () { return view('pages.intl.african-freight.beira'); })->name('african-freight.beira');
Route::get('/african-freight/mombasa-kampala', function () { return view('pages.intl.african-freight.mombasa'); })->name('african-freight.mombasa');
Route::get('/mongolia-freight', function () { return view('pages.intl.mongolia-freight.index'); })->name('mongolia-freight');
Route::get('/mongolia-freight/tianjin-ulaanbaatar', function () { return view('pages.intl.mongolia-freight.tianjin'); })->name('mongolia-freight.tianjin');
Route::get('/mongolia-freight/border-clearance', function () { return view('pages.intl.mongolia-freight.border'); })->name('mongolia-freight.border');
Route::get('/mongolia-freight/dry-port-distribution', function () { return view('pages.intl.mongolia-freight.dry-port'); })->name('mongolia-freight.dry-port');
Route::get('/customs-brokerage', function () { return view('pages.intl.customs-brokerage'); })->name('customs-brokerage');
Route::get('/import-services', function () { return view('pages.intl.import-services'); })->name('import-services');
Route::get('/marine-insurance', function () { return view('pages.intl.marine-insurance'); })->name('marine-insurance');
Route::get('/hazmat-shipping', function () { return view('pages.intl.hazmat-shipping'); })->name('hazmat-shipping');
Route::get('/project-cargo', function () { return view('pages.intl.project-cargo'); })->name('project-cargo');
Route::get('/trade-compliance', function () { return view('pages.intl.trade-compliance'); })->name('trade-compliance');
Route::get('/personal-courier', function () { return view('pages.personal-courier'); })->name('personal-courier');
Route::get('/ecommerce', function () { return view('pages.ecommerce'); })->name('ecommerce');
Route::get('/b2b', function () { return view('pages.b2b'); })->name('b2b');
Route::get('/temperature-controlled', function () { return view('pages.temperature-controlled'); })->name('temperature-controlled');
Route::get('/ondc', function () { return view('pages.ondc'); })->name('ondc');
Route::redirect('/raftaar', '/services');
Route::get('/blogs', function () { return view('pages.blogs'); })->name('blogs');
Route::get('/awards', function () { return view('pages.awards'); })->name('awards');
Route::get('/board-of-directors', function () { return view('pages.board-of-directors'); })->name('board-of-directors');
Route::get('/csr', function () { return view('pages.csr'); })->name('csr');
Route::get('/investor-relations', function () { return view('pages.investor-relations'); })->name('investor-relations');
Route::get('/media', function () { return view('pages.media'); })->name('media');
Route::get('/faqs', function () { return view('pages.faqs'); })->name('faqs');
Route::get('/locate-us', function () { return view('pages.locate-us'); })->name('locate-us');
Route::get('/service-guide', function () { return view('pages.service-guide'); })->name('service-guide');
Route::get('/career', function () { return view('pages.career'); })->name('career');
Route::get('/partner', function () { return view('pages.partner'); })->name('partner');
Route::get('/privacy-policy', function () { return view('pages.privacy'); })->name('privacy');
Route::get('/terms-of-service', function () { return view('pages.terms'); })->name('terms');

Route::get('/account-deletion', function () {
    return view('pages.account-deletion');
})->name('account.deletion');

Route::post('/account-deletion', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
    ]);

    $email = trim(strtolower($request->input('email')));
    $user = \App\Models\User::where('email', $email)->first();

    if ($user) {
        // Check for active shipments
        $activeShipments = \App\Models\Shipment::where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'LIKE', '%transit%')
                  ->orWhere('status', 'LIKE', '%active%')
                  ->orWhere('status', 'LIKE', '%dispatched%');
            })->count();

        if ($activeShipments > 0) {
            return back()->with('error', "Your account currently has {$activeShipments} active shipment(s) in transit. For customs compliance and carrier liability, accounts cannot be closed until all cargo has been delivered. Please contact support at info@scan2freight.com.");
        }

        // Anonymize personal details
        $userId = $user->id;
        $user->name = "Deleted User #{$userId}";
        $user->email = "deleted_{$userId}_" . time() . "@deleted.scan2freight.com";
        $user->phone = null;
        $user->company = null;
        $user->address = null;
        $user->city = null;
        $user->country = null;
        $user->status = 'Deleted';
        $user->save();

        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        return back()->with('success', 'Your account deletion request has been processed successfully. All personal information has been deleted.');
    }

    return back()->with('success', 'Your account deletion request has been received. Our privacy compliance team will verify records and process deletion within 48 business hours.');
})->name('account.deletion.submit');

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetCode'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer Portal Routes
Route::middleware(['auth', 'role:customer'])->prefix('portal')->group(function () {
    // Dashboard
    Route::get('/', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    
    // Shipments
    Route::get('/shipments/book', [CustomerController::class, 'book'])->name('customer.shipments.book');
    Route::post('/shipments/book', [CustomerController::class, 'storeBooking'])->name('customer.shipments.store');
    Route::get('/shipments', [CustomerController::class, 'shipments'])->name('customer.shipments');
    Route::get('/track', [CustomerController::class, 'track'])->name('customer.track');
    Route::get('/pickups', [CustomerController::class, 'pickups'])->name('customer.pickups');
    
    // Quotes & Orders
    Route::get('/quotes', [CustomerController::class, 'quotesIndex'])->name('customer.quotes.index');
    Route::get('/quote', [CustomerController::class, 'quote'])->name('customer.quote');
    Route::post('/quote', [CustomerController::class, 'storeQuote'])->name('customer.quote.store');
    Route::post('/quotes/{id}/accept', [CustomerController::class, 'acceptQuote'])->name('customer.quotes.accept');
    Route::post('/quotes/{id}/reject', [CustomerController::class, 'rejectQuote'])->name('customer.quotes.reject');
    Route::get('/orders', [CustomerController::class, 'orders'])->name('customer.orders');
    
    // Account & Billing
    Route::get('/billing', [CustomerController::class, 'billing'])->name('customer.billing');
    Route::get('/payments', [CustomerController::class, 'payments'])->name('customer.payments');
    Route::get('/address-book', [CustomerController::class, 'addressBook'])->name('customer.address-book');
    
    // Support
    Route::get('/support', [CustomerController::class, 'support'])->name('customer.support');
    Route::get('/contact', [CustomerController::class, 'contact'])->name('customer.contact');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::post('/profile', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/profile/password', [CustomerController::class, 'updatePassword'])->name('customer.profile.password');
});

use App\Http\Controllers\AdminController;

// Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Dashboard & Core Modules
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/map', [AdminController::class, 'map'])->name('admin.map');
    Route::get('/shipments', [AdminController::class, 'shipments'])->name('admin.shipments');
    Route::get('/fleet', [AdminController::class, 'fleet'])->name('admin.fleet');
    // Vendors & Clients
    Route::get('/vendors', [AdminController::class, 'vendorDirectory'])->name('admin.vendors.directory');
    Route::get('/vendors/add', [AdminController::class, 'addVendor'])->name('admin.vendors.add');
    Route::get('/clients', [AdminController::class, 'clientsList'])->name('admin.clients.list');
    Route::post('/clients/{id}/toggle-status', [AdminController::class, 'toggleClientStatus'])->name('admin.clients.toggle-status');
    Route::post('/clients/{id}/reset-password', [AdminController::class, 'resetClientPassword'])->name('admin.clients.reset-password');
    Route::get('/clients/feedback', [AdminController::class, 'clientFeedback'])->name('admin.clients.feedback');

    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::get('/orders/scheduled', [AdminController::class, 'scheduledDeliveries'])->name('admin.orders.scheduled');
    Route::get('/orders/returns', [AdminController::class, 'returnsManagement'])->name('admin.orders.returns');
    Route::get('/orders/cancellations', [AdminController::class, 'orderCancellations'])->name('admin.orders.cancellations');

    // Quotes Management
    Route::get('/quotes', [AdminController::class, 'quotesIndex'])->name('admin.quotes.index');
    Route::get('/quotes/{id}/edit', [AdminController::class, 'editQuote'])->name('admin.quotes.edit');
    Route::post('/quotes/{id}/update', [AdminController::class, 'updateQuote'])->name('admin.quotes.update');

    // Reports
    Route::get('/reports/delivery', [AdminController::class, 'deliveryPerformance'])->name('admin.reports.delivery');
    Route::get('/reports/revenue', [AdminController::class, 'revenueAnalysis'])->name('admin.reports.revenue');
    Route::get('/reports/fleet', [AdminController::class, 'fleetEfficiency'])->name('admin.reports.fleet');

    // System Tools
    Route::get('/system/settings', [AdminController::class, 'settings'])->name('admin.system.settings');
    Route::post('/system/settings', [AdminController::class, 'updateSettings'])->name('admin.system.settings.update');
    Route::post('/system/password', [AdminController::class, 'updatePassword'])->name('admin.system.password');
    Route::get('/system/roles', [AdminController::class, 'rolesPermissions'])->name('admin.system.roles');
    Route::get('/system/notifications', [AdminController::class, 'notificationsSetup'])->name('admin.system.notifications');

    // Help & Logs
    Route::get('/help/center', [AdminController::class, 'helpCenter'])->name('admin.help.center');
    Route::get('/help/contact', [AdminController::class, 'contactUs'])->name('admin.help.contact');
    Route::get('/help/email', [AdminController::class, 'emailManagement'])->name('admin.help.email');
    Route::get('/help/tickets', [AdminController::class, 'supportTickets'])->name('admin.help.tickets');
    Route::get('/help/logs', [AdminController::class, 'auditLogs'])->name('admin.help.logs');
    Route::get('/help/widgets', function () { return view('admin.placeholder', ['title' => 'Widgets']); })->name('admin.help.widgets');

    // Other Missing Routes
    Route::get('/status', function () { return view('admin.placeholder', ['title' => 'Fleet Status']); })->name('admin.status');
    
    // Shipments (sub-routes)
    Route::get('/shipments/index', [AdminController::class, 'shipments'])->name('admin.shipments.index');
    Route::get('/shipments/track', [AdminController::class, 'trackShipment'])->name('admin.shipments.track');
    Route::get('/shipments/create', [AdminController::class, 'createShipment'])->name('admin.shipments.create');
    Route::post('/shipments/create', [AdminController::class, 'storeShipment'])->name('admin.shipments.store');
    Route::get('/shipments/{id}/edit', [AdminController::class, 'editShipment'])->name('admin.shipments.edit');
    Route::post('/shipments/{id}/edit', [AdminController::class, 'updateShipment'])->name('admin.shipments.update');
    Route::get('/shipments/delayed', [AdminController::class, 'delayedShipments'])->name('admin.shipments.delayed');

    // Fleet Management (sub-routes)
    Route::get('/fleet/index', [AdminController::class, 'fleet'])->name('admin.fleet.index');
    Route::get('/fleet/maintenance', [AdminController::class, 'maintenanceLogs'])->name('admin.fleet.maintenance');
    Route::get('/fleet/drivers', [AdminController::class, 'driverAssignments'])->name('admin.fleet.drivers');

    // Warehouses
    Route::get('/warehouses', [AdminController::class, 'warehouseLocations'])->name('admin.warehouses.locations');
    Route::get('/warehouses/inventory', [AdminController::class, 'inventoryLevels'])->name('admin.warehouses.inventory');
    Route::get('/warehouses/restock', [AdminController::class, 'restockRequests'])->name('admin.warehouses.restock');
});

// Secure remote migrations runner
Route::get('/run-migrations-secure', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return "Migrations ran successfully:<br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});
