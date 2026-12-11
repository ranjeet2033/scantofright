<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        $counts = Shipment::where('user_id', $userId)
            ->selectRaw("count(*) as total, sum(case when status = 'In Transit' then 1 else 0 end) as active, sum(case when status = 'Delivered' then 1 else 0 end) as delivered")
            ->first();

        $totalCount = (int) ($counts->total ?? 0);
        $activeCount = (int) ($counts->active ?? 0);
        $deliveredCount = (int) ($counts->delivered ?? 0);

        $recentShipments = Shipment::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact('totalCount', 'activeCount', 'deliveredCount', 'recentShipments'));
    }

    public function book()
    {
        return redirect()->route('customer.quote');
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'weight' => 'required|numeric',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'type' => 'required|string',
            'cargo_value' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $trackingNum = 'TRK' . rand(10000000, 99999999);
        $shipmentId = 'SH-' . rand(1000, 9999);

        $mode = $validated['type'];
        $dimensions = ($request->filled('length') && $request->filled('width') && $request->filled('height'))
            ? $validated['length'] . 'x' . $validated['width'] . 'x' . $validated['height'] . ' cm'
            : 'Standard Cargo Dimensions';

        $valueStr = $request->filled('cargo_value') 
            ? '$' . number_format((double)$request->input('cargo_value'), 2)
            : '$' . number_format(rand(5000, 50000), 2);

        Shipment::create([
            'id' => $shipmentId,
            'user_id' => Auth::id(),
            'tracking_num' => $trackingNum,
            'client' => Auth::user()->name,
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'departure' => date('Y-m-d'),
            'eta' => date('Y-m-d', strtotime('+4 days')),
            'status' => 'Pending',
            'type' => $mode,
            'priority' => 'Standard',
            'value' => $valueStr,
            'weight' => $validated['weight'] . ' kg',
            'dimensions' => $dimensions,
            'lat' => 40.7128,
            'lng' => -74.0060,
            'driver' => 'Unassigned',
            'progress' => 0,
        ]);

        cache()->forget('admin_dashboard_stats');

        return redirect()->route('customer.shipments')->with('success', "Shipment (#{$shipmentId}) booked successfully! Tracking ID: {$trackingNum}");
    }

    public function shipments()
    {
        // Fetch shipments belonging to the logged-in customer
        $rawShipments = Shipment::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        $totalShipments = $rawShipments->count();
        $transitShipments = $rawShipments->where('status', 'In Transit')->count();
        $deliveredShipments = $rawShipments->where('status', 'Delivered')->count();
        $delayedShipments = $rawShipments->where('status', 'Delayed')->count();

        $shipments = $rawShipments->map(function ($s) {
            // Ensure proper icon matching the mode
            $icon = 'fas fa-box';
            if (stripos($s->type, 'sea') !== false) {
                $icon = 'fas fa-ship';
            } elseif (stripos($s->type, 'road') !== false) {
                $icon = 'fas fa-truck';
            } elseif (stripos($s->type, 'air') !== false) {
                $icon = 'fas fa-plane';
            } elseif (stripos($s->type, 'rail') !== false) {
                $icon = 'fas fa-train';
            }
            
            return [
                'id' => $s->id,
                'mode' => $s->type,
                'icon' => $icon,
                'origin' => $s->origin,
                'destination' => $s->destination,
                'est_date' => $s->eta,
                'value' => $s->value,
                'status' => $s->status
            ];
        });

        return view('customer.shipments', compact('shipments', 'totalShipments', 'transitShipments', 'deliveredShipments', 'delayedShipments'));
    }

    public function track(Request $request)
    {
        $queryNum = $request->query('tracking_num');
        
        if ($queryNum) {
            $s = Shipment::where('tracking_num', $queryNum)->orWhere('id', $queryNum)->first();
        } else {
            $s = null;
        }

        if (!$s) {
            $shipment = null;
        } else {
            $status = $s->status;
            $statusLower = strtolower(trim((string)$status));
            $isDelivered = in_array($statusLower, ['delivered', 'completed', 'received']);
            $isDelayed = in_array($statusLower, ['delayed', 'hold', 'exception']);

            $stageIndex = 2;
            if ($isDelivered) {
                $stageIndex = 8;
            } elseif ($statusLower === 'out for delivery') {
                $stageIndex = 7;
            } elseif (in_array($statusLower, ['customs clearance', 'customs'])) {
                $stageIndex = 6;
            } elseif (in_array($statusLower, ['in transit', 'on the way', 'en route']) || $isDelayed) {
                $stageIndex = 5;
            } elseif ($statusLower === 'dispatched') {
                $stageIndex = 4;
            } elseif ($statusLower === 'processing') {
                $stageIndex = 3;
            }

            $createdAt = $s->created_at ? \Carbon\Carbon::parse($s->created_at) : now()->subDays(2);
            $departure = $s->departure ? \Carbon\Carbon::parse($s->departure) : $createdAt->copy()->addDay();
            $eta = $s->eta ? \Carbon\Carbon::parse($s->eta) : $departure->copy()->addDays(2);

            // Dynamic progress calculation
            if ($s->progress !== null && (int)$s->progress > 0) {
                $progress = min(100, max(0, (int)$s->progress));
            } else {
                switch ($stageIndex) {
                    case 8: $progress = 100; break;
                    case 7: $progress = 90; break;
                    case 6: $progress = 80; break;
                    case 5: $progress = 60; break;
                    case 4: $progress = 40; break;
                    case 3: $progress = 25; break;
                    case 2: default: $progress = 15; break;
                }
            }

            $timeline = [
                [
                    'title' => 'Booking Confirmed',
                    'time' => $createdAt->format('M d, Y - h:i A'),
                    'status' => 'completed',
                    'desc' => 'Consignment booking confirmed via ' . ($s->type ?: 'Freight') . '. Waybill generated.'
                ],
                [
                    'title' => 'Received at Origin Hub',
                    'time' => $createdAt->copy()->addMinutes(45)->format('M d, Y - h:i A'),
                    'status' => ($stageIndex === 2 && !$isDelayed) ? 'active' : ($stageIndex > 2 ? 'completed' : 'pending'),
                    'desc' => 'Cargo received and logged at origin facility: ' . ($s->origin ?: 'Origin')
                ],
                [
                    'title' => 'Processing & Clearance',
                    'time' => $createdAt->copy()->addHours(2)->format('M d, Y - h:i A'),
                    'status' => ($stageIndex === 3 && !$isDelayed) ? 'active' : ($stageIndex > 3 ? 'completed' : 'pending'),
                    'desc' => 'Weight verified (' . ($s->weight ?: 'Standard cargo') . ') and export documentation cleared.'
                ],
                [
                    'title' => 'Dispatched from Hub',
                    'time' => $departure->copy()->setTime(8, 30)->format('M d, Y - h:i A'),
                    'status' => ($stageIndex === 4 && !$isDelayed) ? 'active' : ($stageIndex > 4 ? 'completed' : 'pending'),
                    'desc' => 'Consignment departed origin on route with carrier ' . ($s->driver ?: 'Fleet Operations')
                ],
                [
                    'title' => $isDelayed ? 'Transit Delay Reported' : 'In Transit',
                    'time' => $departure->copy()->addHours(6)->format('M d, Y - h:i A'),
                    'status' => $isDelayed ? 'delayed' : (($stageIndex === 5) ? 'active' : ($stageIndex > 5 ? 'completed' : 'pending')),
                    'desc' => $isDelayed
                        ? ('Transit delay reported: ' . ($s->cause ?: ($s->delay_hours ? $s->delay_hours . ' hrs hold' : 'Operational delay')))
                        : ('Cargo en route to ' . ($s->destination ?: 'Destination') . ' (' . $progress . '% completed).')
                ],
                [
                    'title' => 'Port & Customs Clearance',
                    'time' => $eta->copy()->subHours(10)->format('M d, Y - h:i A'),
                    'status' => ($stageIndex === 6 && !$isDelayed) ? 'active' : ($stageIndex > 6 ? 'completed' : 'pending'),
                    'desc' => 'Arrival at destination port border inspection terminal and regulatory clearance granted.'
                ],
                [
                    'title' => 'Out for Final Delivery',
                    'time' => $eta->copy()->setTime(9, 30)->format('M d, Y - h:i A'),
                    'status' => ($stageIndex === 7 && !$isDelayed) ? 'active' : ($stageIndex > 7 ? 'completed' : 'pending'),
                    'desc' => 'Arrived at destination hub; out for final delivery with courier.'
                ],
                [
                    'title' => 'Delivered',
                    'time' => $isDelivered ? ($s->updated_at ? $s->updated_at->format('M d, Y - h:i A') : $eta->format('M d, Y - h:i A')) : ('Estimated ' . $eta->format('M d, Y')),
                    'status' => $isDelivered ? 'completed' : 'pending',
                    'desc' => $isDelivered ? 'Shipment successfully delivered to consignee.' : 'Final delivery estimate to destination address.'
                ]
            ];

            $shipment = [
                'id' => $s->id,
                'tracking_num' => $s->tracking_num,
                'status' => $s->status,
                'origin' => $s->origin,
                'destination' => $s->destination,
                'departure' => $s->departure ? date('M d, Y', strtotime($s->departure)) : 'Pending',
                'est_date' => $s->eta ? date('M d, Y', strtotime($s->eta)) : 'Pending',
                'weight' => $s->weight ?: 'N/A',
                'dimensions' => $s->dimensions ?: 'Standard',
                'carrier' => 'Scan2Freight Carrier',
                'driver' => $s->driver ?: 'Assigned Courier',
                'priority' => $s->priority ?: 'Standard',
                'progress' => $progress,
                'delay_hours' => $s->delay_hours,
                'cause' => $s->cause,
                'timeline' => $timeline
            ];
        }

        return view('customer.track', compact('shipment'));
    }

    public function pickups()
    {
        // Mock dynamic pickups from shipments
        $rawPickups = Shipment::where('user_id', Auth::id())
            ->get()
            ->map(function ($s, $index) {
                return [
                    'id' => 'PKP-00' . ($index + 1),
                    'date' => date('Y-m-d', strtotime($s->created_at)) . ' 10:00 - 12:00',
                    'address' => $s->origin,
                    'driver' => $s->driver ?: 'Unassigned',
                    'notes' => $s->priority . ' Priority Cargo',
                    'status' => $s->status === 'Pending' ? 'Scheduled' : ($s->status === 'Delivered' ? 'Completed' : 'Scheduled')
                ];
            });

        $totalPickups = $rawPickups->count();
        $scheduledPickups = $rawPickups->where('status', 'Scheduled')->count();
        $completedPickups = $rawPickups->where('status', 'Completed')->count();

        $pickups = $rawPickups;

        return view('customer.pickups', compact('pickups', 'totalPickups', 'scheduledPickups', 'completedPickups'));
    }

    public function quotesIndex()
    {
        $quotes = \App\Models\Quote::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('customer.quotes.index', compact('quotes'));
    }

    public function quote()
    {
        $countries = [
            "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Côte d'Ivoire", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo (Congo-Brazzaville)", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czechia (Czech Republic)", "Democratic Republic of the Congo", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini (fmr. 'Swaziland')", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Holy See", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar (formerly Burma)", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau", "Palestine State", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States of America", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
        ];
        return view('customer.quote', compact('countries'));
    }

    public function storeQuote(Request $request)
    {
        $origin = trim(($request->input('origin_city') ?: '') . ($request->input('origin_country') ? ', ' . $request->input('origin_country') : ''), ', ');
        if (!$origin) {
            $origin = $request->input('origin', 'Not specified');
        }

        $destination = trim(($request->input('destination_city') ?: '') . ($request->input('destination_country') ? ', ' . $request->input('destination_country') : ''), ', ');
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

        $dimensions = ($length && $width && $height) ? "{$length}x{$width}x{$height} cm" : ($request->input('dimensions') ?: 'Standard Cargo Dimensions');

        $mode = $request->input('mode') ?: $request->input('freight_type', 'Multimodal Freight');

        $user = Auth::user();
        $contactName = $request->input('contact_name') ?: ($user ? $user->name : 'Guest');
        $contactEmail = $request->input('contact_email') ?: ($user ? $user->email : '');
        $contactPhone = $request->input('contact_phone') ?: '';
        $company = $request->input('contact_company') ?: '';

        $descParts = [];
        if ($request->input('commodity_class') || $request->input('commodity_description')) {
            $descParts[] = "Commodity: " . ($request->input('commodity_description') ?: 'General Cargo') . " (" . ($request->input('commodity_class') ?: 'General') . ")";
        }
        if ($request->input('sea_container')) {
            $descParts[] = "Container / Package: " . $request->input('sea_container');
        }
        if ($request->input('incoterms')) {
            $descParts[] = "Incoterms: " . $request->input('incoterms');
        }
        if ($request->input('departure_type') || $request->input('arrival_type')) {
            $descParts[] = "Routing Types: " . ($request->input('departure_type') ?: 'Standard') . " -> " . ($request->input('arrival_type') ?: 'Standard');
        }
        if ($request->input('insurance_required')) {
            $descParts[] = "Insurance Required: Yes";
        }
        if ($request->input('is_oog')) {
            $descParts[] = "OOG Cargo: Yes (Per piece: " . $request->input('oog_dim_per_piece') . ", " . $request->input('oog_weight_per_piece') . "kg)";
        }
        if ($request->input('description')) {
            $descParts[] = "Notes: " . $request->input('description');
        }
        $descParts[] = "Contact Name: {$contactName}";
        $descParts[] = "Contact Email: {$contactEmail}";
        if ($contactPhone) {
            $descParts[] = "Contact Phone: {$contactPhone}";
        }
        if ($company) {
            $descParts[] = "Contact Company: {$company}";
        }

        $desc = implode(" \n", $descParts);

        $quoteId = 'QT-' . rand(10000, 99999);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/quotes'), $filename);
            $attachmentPath = '/uploads/quotes/' . $filename;
        }

        $quote = \App\Models\Quote::create([
            'id' => $quoteId,
            'user_id' => Auth::id(),
            'origin' => $origin,
            'destination' => $destination,
            'freight_type' => $mode,
            'cargo_value' => (double) ($request->input('cargo_value') ?: 0),
            'accepted_freight' => $request->input('accepted_freight'),
            'ideal_freight' => $request->input('ideal_freight'),
            'weight' => (double) filter_var($weight, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
            'dimensions' => $dimensions,
            'description' => $desc,
            'attachment' => $attachmentPath,
            'status' => 'Pending Review',
        ]);

        // Notify Admin configured email
        $notifyEmail = \App\Support\SystemSettings::get('quote_notification_email')
            ?: \App\Support\SystemSettings::get('email');

        if ($notifyEmail && filter_var($notifyEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::to($notifyEmail)->send(
                    new \App\Mail\NewQuoteNotificationMail($quote, $contactName, $contactEmail, $contactPhone)
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Quote notification mail send failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('customer.quotes.index')->with('success', "Your quotation request (#{$quoteId}) has been submitted successfully! We will review all specifications and assign a rate shortly.");
    }

    public function acceptQuote($id)
    {
        $quote = \App\Models\Quote::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        if ($quote->status !== 'Quoted') {
            return back()->with('error', 'Only quoted requests can be accepted.');
        }

        $quote->update(['status' => 'Accepted']);

        // Create shipment automatically
        $trackingNum = 'TRK' . rand(10000000, 99999999);
        $shipmentId = 'SH-' . rand(1000, 9999);

        // Generate coordinate offsets (mock details)
        $lat = 40.7128 + (rand(-100, 100) / 50.0);
        $lng = -74.0060 + (rand(-100, 100) / 50.0);

        \App\Models\Shipment::create([
            'id' => $shipmentId,
            'user_id' => Auth::id(),
            'tracking_num' => $trackingNum,
            'client' => Auth::user()->name,
            'origin' => $quote->origin,
            'destination' => $quote->destination,
            'departure' => date('Y-m-d'),
            'eta' => date('Y-m-d', strtotime('+5 days')),
            'status' => 'Pending',
            'type' => $quote->freight_type,
            'priority' => 'Standard',
            'value' => '$' . number_format($quote->price ?: 0, 2),
            'weight' => $quote->weight . ' kg',
            'dimensions' => $quote->dimensions,
            'lat' => $lat,
            'lng' => $lng,
            'driver' => 'Unassigned',
            'progress' => 0,
        ]);

        cache()->forget('admin_dashboard_stats');

        return redirect()->route('customer.shipments')->with('success', 'Quote accepted and shipment booked successfully! Tracking ID: ' . $trackingNum);
    }

    public function rejectQuote($id)
    {
        $quote = \App\Models\Quote::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        if ($quote->status !== 'Quoted') {
            return back()->with('error', 'Only quoted requests can be rejected.');
        }

        $quote->update(['status' => 'Rejected']);

        return back()->with('success', 'Quote rejected.');
    }

    public function orders()
    {
        $rawOrders = Order::where('user_id', Auth::id())->get();
        $totalOrders = $rawOrders->count();
        $inProgressOrders = $rawOrders->where('status', 'In Progress')->count();
        $completedOrders = $rawOrders->where('status', 'Completed')->count();
        $pendingPaymentOrders = $rawOrders->where('status', 'Pending Payment')->count();

        $orders = $rawOrders->map(function ($o) {
            return [
                'id' => $o->id,
                'date' => date('M d, Y', strtotime($o->date)),
                'mode' => 'Freight Delivery',
                'origin' => $o->client,
                'destination' => $o->email,
                'price' => $o->value,
                'status' => $o->status
            ];
        });

        return view('customer.orders', compact('orders', 'totalOrders', 'inProgressOrders', 'completedOrders', 'pendingPaymentOrders'));
    }

    public function billing()
    {
        $invoices = Order::where('user_id', Auth::id())
            ->get()
            ->map(function ($o, $index) {
                return [
                    'id' => 'INV-2026-00' . ($index + 80),
                    'order_id' => $o->id,
                    'date' => $o->date,
                    'due_date' => date('Y-m-d', strtotime($o->date . ' + 14 days')),
                    'amount' => $o->value,
                    'status' => $o->payment === 'Paid' ? 'Paid' : 'Pending'
                ];
            });

        return view('customer.billing', compact('invoices'));
    }

    public function payments()
    {
        $cards = [
            [
                'brand' => 'Visa',
                'last4' => '4242',
                'expiry' => '12/28',
                'name' => Auth::user()->name,
                'primary' => true
            ],
            [
                'brand' => 'Mastercard',
                'last4' => '8888',
                'expiry' => '06/27',
                'name' => Auth::user()->name,
                'primary' => false
            ]
        ];

        return view('customer.payments', compact('cards'));
    }

    public function addressBook()
    {
        $addresses = [
            [
                'label' => 'HQ Warehouse (Primary)',
                'name' => Auth::user()->name,
                'phone' => '+1 (555) 123-4567',
                'address' => '123 Main Street, Suite 400, New York, NY 10001'
            ],
            [
                'label' => 'California Distribution Center',
                'name' => 'Sarah Connor',
                'phone' => '+1 (555) 987-6543',
                'address' => '456 Westlake Blvd, Los Angeles, CA 90025'
            ]
        ];

        return view('customer.address-book', compact('addresses'));
    }

    public function support()
    {
        $tickets = Ticket::where('user_id', Auth::id())->get();
        $totalTickets = $tickets->count();
        $openTickets = $tickets->where('status', 'Open')->count();
        $inProgressTickets = $tickets->where('status', 'In Progress')->count();
        $resolvedTickets = $tickets->where('status', 'Resolved')->count();

        $tickets = $tickets->map(function ($t) {
            return [
                'id' => $t->id,
                'title' => $t->title,
                'category' => $t->category,
                'priority' => $t->priority,
                'date' => $t->date,
                'status' => $t->status
            ];
        });

        return view('customer.support', compact('tickets', 'totalTickets', 'openTickets', 'inProgressTickets', 'resolvedTickets'));
    }

    public function contact()
    {
        return view('customer.contact');
    }

    public function profile()
    {
        return view('customer.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? null,
        ]);

        return back()->with('success', 'Profile information updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password settings updated successfully!');
    }
}
