<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\Vehicle;
use App\Models\MaintenanceLog;
use App\Models\Driver;
use App\Models\Warehouse;
use App\Models\Inventory;
use App\Models\RestockRequest;
use App\Models\Vendor;
use App\Models\Feedback;
use App\Models\Ticket;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Cache the dashboard computation stats for 5 minutes
        $dashboardData = cache()->remember('admin_dashboard_stats', 300, function () {
            // Compute stats dynamically from the database using aggregated queries
            $totalShipments = Shipment::count();
            
            $statusCounts = Shipment::selectRaw("status, count(*) as cnt")
                ->groupBy('status')
                ->pluck('cnt', 'status');

            $inTransitCount = (int)($statusCounts['In Transit'] ?? 0);
            $deliveredCount = (int)($statusCounts['Delivered'] ?? 0);
            $delayedCount = (int)($statusCounts['Delayed'] ?? 0);
            $pendingCount = (int)($statusCounts['Pending'] ?? 0);
            
            $activeShipments = $inTransitCount;
            $deliveredToday = $deliveredCount;
            $pendingOrders = Order::whereIn('status', ['Processing', 'Pending', 'Pending Payment'])->count();
            
            // Dynamic revenue in USD ($) from real orders and accepted quotes
            $orderRev = Order::select('value')->get()->sum(function ($o) {
                return (double) filter_var($o->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            });
            $quoteRev = \App\Models\Quote::where('status', 'Accepted')->sum('price');
            $totalRevenue = $orderRev + $quoteRev;
            $revenueFormatted = '$' . number_format($totalRevenue, 2);

            $onTimeRate = $totalShipments > 0 ? round((($deliveredCount + $inTransitCount) / $totalShipments) * 100) : 100;
            $activeClients = User::where('role', 'customer')->count();
            $pendingQuotesCount = \App\Models\Quote::where('status', 'Pending Review')->count();

            // Dynamic chart data for last 6 months (Single aggregated query, MySQL + SQLite compatible)
            $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
            $ymExpr = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite'
                ? "strftime('%Y-%m', created_at)"
                : "DATE_FORMAT(created_at, '%Y-%m')";
            $monthlyStats = Shipment::where('created_at', '>=', $sixMonthsAgo)
                ->selectRaw("{$ymExpr} as ym, status, count(*) as cnt")
                ->groupBy('ym', 'status')
                ->get();

            $chartLabels = [];
            $chartTotalData = [];
            $chartDeliveredData = [];

            for ($i = 5; $i >= 0; $i--) {
                $monthDate = now()->subMonths($i);
                $ym = $monthDate->format('Y-m');
                $chartLabels[] = $monthDate->format('M');
                
                $chartTotalData[] = (int) $monthlyStats->where('ym', $ym)->sum('cnt');
                $chartDeliveredData[] = (int) $monthlyStats->where('ym', $ym)->where('status', 'Delivered')->sum('cnt');
            }

            return compact(
                'activeShipments',
                'deliveredToday',
                'pendingOrders',
                'revenueFormatted',
                'onTimeRate',
                'activeClients',
                'pendingQuotesCount',
                'totalShipments',
                'inTransitCount',
                'deliveredCount',
                'delayedCount',
                'pendingCount',
                'chartLabels',
                'chartTotalData',
                'chartDeliveredData'
            );
        });

        // Dynamic recent activities from real shipments (Real-time)
        $latestShipments = Shipment::orderBy('created_at', 'desc')->limit(5)->get();
        $recentActivity = $latestShipments->map(function ($s) {
            return [
                'icon' => $s->status === 'Delivered' ? 'check' : ($s->status === 'Delayed' ? 'exclamation-triangle' : 'box'),
                'class' => $s->status === 'Delivered' ? 'green' : ($s->status === 'Delayed' ? 'red' : 'blue'),
                'title' => "Shipment #{$s->id} ({$s->status})",
                'desc' => "Client {$s->client}: {$s->origin} to {$s->destination}",
                'time' => $s->created_at ? $s->created_at->diffForHumans() : 'Recently'
            ];
        });

        // Dynamic active deliveries (Real-time)
        $activeDeliveries = Shipment::whereIn('status', ['In Transit', 'Pending', 'Delivered', 'Delayed'])->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', array_merge($dashboardData, [
            'recentActivity' => $recentActivity,
            'activeDeliveries' => $activeDeliveries,
            'chartLabels' => json_encode($dashboardData['chartLabels']),
            'chartTotalData' => json_encode($dashboardData['chartTotalData']),
            'chartDeliveredData' => json_encode($dashboardData['chartDeliveredData'])
        ]));
    }

    public function map()
    {
        $shipments = Shipment::all();
        $selected = Shipment::where('status', 'In Transit')->first() ?: Shipment::first();

        $mappedShipments = $shipments->map(function ($s) {
            $color = '#3b82f6';
            if ($s->status === 'Delivered') $color = '#10b981';
            else if ($s->status === 'Delayed') $color = '#f59e0b';
            else if ($s->status === 'Pending') $color = '#8b5cf6';
            else if ($s->status === 'Returned') $color = '#ef4444';

            return [
                'id' => $s->id,
                'lat' => (double) ($s->lat ?: 40.7128),
                'lng' => (double) ($s->lng ?: -74.0060),
                'color' => $color,
                'text' => $s->status . ' - ' . $s->origin . ' to ' . $s->destination
            ];
        });

        return view('admin.map', compact('shipments', 'selected', 'mappedShipments'));
    }

    public function shipments()
    {
        $rawShipments = Shipment::all();
        $totalShipments = $rawShipments->count();
        $inTransitCount = $rawShipments->where('status', 'In Transit')->count();
        $deliveredCount = $rawShipments->where('status', 'Delivered')->count();
        $delayedCount = $rawShipments->whereIn('status', ['Delayed', 'Pending'])->count();

        // Calculate weights and values dynamically
        $totalWeight = $rawShipments->sum(function ($s) {
            return (double) filter_var($s->weight ?: $s->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $avgWeight = $totalShipments > 0 ? round($totalWeight / $totalShipments) : 0;

        $totalValue = $rawShipments->sum(function ($s) {
            return (double) filter_var($s->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $avgValue = $totalShipments > 0 ? round($totalValue / $totalShipments) : 0;

        $totalItems = $totalShipments;
        $avgItems = $totalShipments > 0 ? 1 : 0;

        $shipments = $rawShipments->map(function ($s) {
            return [
                'id' => $s->id,
                'tracking_num' => $s->tracking_num,
                'client' => $s->client,
                'origin' => $s->origin,
                'destination' => $s->destination,
                'departure' => $s->departure ?: 'N/A',
                'eta' => $s->eta ?: 'N/A',
                'status' => $s->status,
                'type' => (stripos($s->type, 'air') !== false) ? 'Air' : ((stripos($s->type, 'sea') !== false || stripos($s->type, 'ocean') !== false) ? 'Sea' : ((stripos($s->type, 'rail') !== false) ? 'Rail' : 'Road')),
                'priority' => $s->priority
            ];
        });

        return view('admin.shipments.index', compact(
            'shipments',
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'totalWeight',
            'avgWeight',
            'totalValue',
            'avgValue',
            'totalItems',
            'avgItems'
        ));
    }

    public function trackShipment(Request $request)
    {
        $trackingNum = $request->query('tracking_num');
        $shipment = null;

        if ($trackingNum) {
            $s = Shipment::where('id', $trackingNum)
                ->orWhere('tracking_num', $trackingNum)
                ->first();

            if ($s) {
                $statusLower = strtolower(trim((string)$s->status));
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

                $timeline = [
                    [
                        'status' => 'completed',
                        'title' => 'Booking Confirmed',
                        'time' => $createdAt->format('M d, Y H:i'),
                        'desc' => 'Consignment booking confirmed for ' . ($s->client ?: 'Consignee') . ' via ' . ($s->type ?: 'Freight') . '.'
                    ],
                    [
                        'status' => ($stageIndex === 2 && !$isDelayed) ? 'active' : ($stageIndex > 2 ? 'completed' : 'pending'),
                        'title' => 'Received at Origin Hub',
                        'time' => $createdAt->copy()->addMinutes(45)->format('M d, Y H:i'),
                        'desc' => 'Cargo received and scanned at origin terminal: ' . ($s->origin ?: 'Origin')
                    ],
                    [
                        'status' => ($stageIndex === 3 && !$isDelayed) ? 'active' : ($stageIndex > 3 ? 'completed' : 'pending'),
                        'title' => 'Processing & Clearance',
                        'time' => $createdAt->copy()->addHours(2)->format('M d, Y H:i'),
                        'desc' => 'Security scan, cargo weigh-in (' . ($s->weight ?: '1,200 kg') . '), and export documentation cleared.'
                    ],
                    [
                        'status' => ($stageIndex === 4 && !$isDelayed) ? 'active' : ($stageIndex > 4 ? 'completed' : 'pending'),
                        'title' => 'Dispatched from Hub',
                        'time' => $departure->copy()->setTime(8, 30)->format('M d, Y H:i'),
                        'desc' => 'Consignment left origin warehouse: ' . ($s->origin ?: 'Origin') . ' with carrier ' . ($s->driver ?: 'Fleet Ops')
                    ],
                    [
                        'status' => $isDelayed ? 'delayed' : (($stageIndex === 5) ? 'active' : ($stageIndex > 5 ? 'completed' : 'pending')),
                        'title' => $isDelayed ? 'Transit Delay Reported' : 'In Transit',
                        'time' => $departure->copy()->addHours(6)->format('M d, Y H:i'),
                        'desc' => $isDelayed
                            ? ('Transit delay reported: ' . ($s->cause ?: ($s->delay_hours ? $s->delay_hours . ' hrs hold' : 'Operational delay')))
                            : ('Consignment en route to ' . ($s->destination ?: 'Destination') . ' (' . ($s->progress ?: 60) . '% completed)')
                    ],
                    [
                        'status' => ($stageIndex === 6 && !$isDelayed) ? 'active' : ($stageIndex > 6 ? 'completed' : 'pending'),
                        'title' => 'Customs Clearance',
                        'time' => $eta->copy()->subHours(10)->format('M d, Y H:i'),
                        'desc' => 'Destination port customs inspection and border clearance granted.'
                    ],
                    [
                        'status' => ($stageIndex === 7 && !$isDelayed) ? 'active' : ($stageIndex > 7 ? 'completed' : 'pending'),
                        'title' => 'Out for Delivery',
                        'time' => $eta->copy()->setTime(9, 30)->format('M d, Y H:i'),
                        'desc' => 'Package out for final mile delivery to recipient at ' . ($s->destination ?: 'Destination')
                    ],
                    [
                        'status' => $isDelivered ? 'completed' : 'pending',
                        'title' => 'Delivered',
                        'time' => $isDelivered ? ($s->updated_at ? $s->updated_at->format('M d, Y H:i') : $eta->format('M d, Y H:i')) : 'Pending',
                        'desc' => 'Consignment received and signed for at destination: ' . ($s->destination ?: 'Destination')
                    ]
                ];

                $shipment = [
                    'id' => $s->id,
                    'raw' => $s,
                    'tracking_num' => $s->tracking_num,
                    'client' => $s->client,
                    'status' => $s->status,
                    'progress' => (int)($s->progress ?: 0),
                    'carrier' => $s->driver ?: 'Scan2Freight Logistics',
                    'driver' => $s->driver ?: 'Unassigned',
                    'weight' => $s->weight ?: '1,200 kg',
                    'dimensions' => $s->dimensions ?: '120 x 80 x 160 cm',
                    'priority' => $s->priority,
                    'origin' => $s->origin,
                    'destination' => $s->destination,
                    'departure' => $s->departure,
                    'est_date' => $s->eta ?: 'N/A',
                    'eta' => $s->eta,
                    'delay_hours' => $s->delay_hours,
                    'severity' => $s->severity,
                    'cause' => $s->cause,
                    'lat' => $s->lat ?: 40.7128,
                    'lng' => $s->lng ?: -74.0060,
                    'timeline' => $timeline
                ];
            }
        }

        // Get recent tracking numbers from DB
        $recentTracks = Shipment::orderBy('created_at', 'desc')->limit(4)->pluck('id');
        $drivers = ['John Doe', 'David Lee', 'Sarah Smith', 'Vikram Singh', 'Unassigned'];

        return view('admin.shipments.track', compact('shipment', 'trackingNum', 'recentTracks', 'drivers'));
    }

    public function createShipment()
    {
        $customers = User::where('role', 'customer')->get();
        return view('admin.shipments.create', compact('customers'));
    }

    public function storeShipment(Request $request)
    {
        $validated = $request->validate([
            'client' => 'required|string|max:255',
            'user_id' => 'nullable|integer',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'type' => 'required|string',
            'priority' => 'required|string',
            'status' => 'required|string',
            'weight' => 'required|string',
            'value' => 'required|string',
            'departure' => 'nullable|date',
            'eta' => 'nullable|date',
        ]);

        $trk = 'TRK' . rand(10000000, 99999999);

        // Generate coordinate offsets for map tracking
        $lat = 40.7128 + (rand(-100, 100) / 50.0);
        $lng = -74.0060 + (rand(-100, 100) / 50.0);

        $valNum = (double) filter_var($validated['value'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

        Shipment::create([
            'id' => $trk,
            'user_id' => $validated['user_id'] ?: null,
            'tracking_num' => $trk,
            'client' => $validated['client'],
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'departure' => $validated['departure'] ?: date('Y-m-d'),
            'eta' => $validated['eta'] ?: date('Y-m-d', strtotime('+5 days')),
            'status' => $validated['status'],
            'type' => $validated['type'],
            'priority' => $validated['priority'],
            'value' => '$' . number_format($valNum, 2),
            'weight' => $validated['weight'] . ' kg',
            'lat' => $lat,
            'lng' => $lng,
            'progress' => $validated['status'] === 'Delivered' ? 100 : ($validated['status'] === 'In Transit' ? 50 : 0)
        ]);

        // Clear dashboard cache so new shipment reflects instantly
        cache()->forget('admin_dashboard_stats');

        return redirect()->route('admin.shipments.index')->with('success', "Shipment {$trk} created and registered successfully!");
    }

    public function editShipment($id)
    {
        $shipment = Shipment::findOrFail($id);
        
        // Clean numeric values for form display
        $cleanWeight = (double) filter_var($shipment->weight, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $cleanValue = (double) filter_var($shipment->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        
        // Get sample drivers list
        $drivers = ['John Doe', 'David Lee', 'Sarah Smith', 'Unassigned'];

        return view('admin.shipments.edit', compact('shipment', 'cleanWeight', 'cleanValue', 'drivers'));
    }

    public function updateShipment(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'client' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'type' => 'nullable|string',
            'priority' => 'nullable|string',
            'weight' => 'nullable|string',
            'value' => 'nullable|string',
            'departure' => 'nullable|date',
            'eta' => 'nullable|date',
            'status' => 'required|string',
            'driver' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
            'delay_hours' => 'nullable|string',
            'severity' => 'nullable|string',
            'cause' => 'nullable|string',
            'redirect_to' => 'nullable|string',
        ]);

        $status = $validated['status'];
        $statusLower = strtolower(trim($status));
        $progress = (isset($validated['progress']) && $validated['progress'] !== '') ? (int)$validated['progress'] : null;

        // Sensible default progress mapping if admin didn't manually provide it
        if ($progress === null) {
            if (in_array($statusLower, ['delivered', 'completed', 'received'])) {
                $progress = 100;
            } elseif ($statusLower === 'out for delivery') {
                $progress = 90;
            } elseif (in_array($statusLower, ['customs clearance', 'customs'])) {
                $progress = 80;
            } elseif (in_array($statusLower, ['in transit', 'on the way', 'en route'])) {
                $progress = max(60, (int)$shipment->progress);
            } elseif (in_array($statusLower, ['delayed', 'hold', 'exception'])) {
                $progress = max(50, (int)$shipment->progress);
            } elseif ($statusLower === 'dispatched') {
                $progress = max(40, (int)$shipment->progress);
            } elseif ($statusLower === 'processing') {
                $progress = max(25, (int)$shipment->progress);
            } else {
                $progress = max(15, (int)$shipment->progress);
            }
        }

        $weight = isset($validated['weight']) && $validated['weight'] !== ''
            ? (strpos($validated['weight'], 'kg') !== false ? $validated['weight'] : $validated['weight'] . ' kg')
            : $shipment->weight;

        $value = isset($validated['value']) && $validated['value'] !== ''
            ? (strpos($validated['value'], '$') !== false ? $validated['value'] : '$' . number_format((double) filter_var($validated['value'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2))
            : $shipment->value;

        $shipment->update([
            'client' => $validated['client'] ?? $shipment->client,
            'origin' => $validated['origin'] ?? $shipment->origin,
            'destination' => $validated['destination'] ?? $shipment->destination,
            'type' => $validated['type'] ?? $shipment->type,
            'priority' => $validated['priority'] ?? $shipment->priority,
            'weight' => $weight,
            'value' => $value,
            'departure' => array_key_exists('departure', $validated) ? $validated['departure'] : $shipment->departure,
            'eta' => array_key_exists('eta', $validated) ? $validated['eta'] : $shipment->eta,
            'status' => $status,
            'driver' => array_key_exists('driver', $validated) ? ($validated['driver'] ?: 'Unassigned') : $shipment->driver,
            'progress' => $progress,
            'delay_hours' => array_key_exists('delay_hours', $validated) ? $validated['delay_hours'] : $shipment->delay_hours,
            'severity' => array_key_exists('severity', $validated) ? $validated['severity'] : $shipment->severity,
            'cause' => array_key_exists('cause', $validated) ? $validated['cause'] : $shipment->cause,
        ]);

        cache()->forget('admin_dashboard_stats');

        if ($request->input('redirect_to') === 'track') {
            return redirect()->route('admin.shipments.track', ['tracking_num' => $shipment->tracking_num ?: $shipment->id])
                ->with('success', "Tracking timeline and status updated to '{$status}' successfully!");
        }

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment ID ' . $id . ' updated successfully!');
    }

    public function delayedShipments()
    {
        $rawShipments = Shipment::where('status', 'Delayed')->get();
        $totalDelayed = $rawShipments->count();
        $criticalDelays = $rawShipments->whereIn('severity', ['HIGH', 'CRITICAL', 'High', 'Critical'])->count();
        
        $sumHours = $rawShipments->sum(function ($s) {
            return (double) filter_var($s->delay_hours ?: '24', FILTER_SANITIZE_NUMBER_INT);
        });
        $avgDelayTime = $totalDelayed > 0 ? round($sumHours / $totalDelayed) : 24;

        $totalImpact = $rawShipments->sum(function ($s) {
            return (double) filter_var($s->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $financialImpact = '$' . number_format($totalImpact / 1000, 1) . 'K';

        $shipments = $rawShipments->map(function ($s) {
            return [
                'id' => $s->id,
                'client' => $s->client,
                'email' => 'client@cargomax.com',
                'origin' => $s->origin,
                'destination' => $s->destination,
                'carrier' => $s->driver ?: 'Scan2Freight Carrier',
                'delay_hours' => $s->delay_hours ?: '24h',
                'due_date' => $s->eta,
                'severity' => $s->severity ?: 'HIGH',
                'cause' => $s->cause ?: 'Traffic Delay',
                'status' => $s->status
            ];
        });

        return view('admin.shipments.delayed', compact('shipments', 'totalDelayed', 'criticalDelays', 'avgDelayTime', 'financialImpact'));
    }

    public function fleet()
    {
        $vehicles = Vehicle::all();
        return view('admin.fleet.index', compact('vehicles'));
    }

    public function maintenanceLogs()
    {
        $logs = MaintenanceLog::all();
        return view('admin.fleet.maintenance', compact('logs'));
    }

    public function driverAssignments()
    {
        $drivers = Driver::all()->map(function ($d) {
            return [
                'name' => $d->name,
                'id' => $d->id,
                'status' => $d->status,
                'rating' => $d->rating,
                'vehicle' => $d->vehicle,
                'location' => $d->location,
                'time' => $d->time,
                'deliveries' => $d->deliveries,
                'ontime' => $d->ontime
            ];
        });
        return view('admin.fleet.drivers', compact('drivers'));
    }

    public function warehouseLocations()
    {
        $warehouses = Warehouse::all();
        return view('admin.warehouses.locations', compact('warehouses'));
    }

    public function inventoryLevels()
    {
        $inventory = Inventory::all();
        return view('admin.warehouses.inventory', compact('inventory'));
    }

    public function restockRequests()
    {
        $requests = RestockRequest::all();
        return view('admin.warehouses.restock', compact('requests'));
    }

    public function vendorDirectory()
    {
        $vendors = Vendor::all()->map(function ($v) {
            return [
                'id' => $v->id,
                'name' => $v->name,
                'badges' => explode(',', $v->badges),
                'category' => $v->category,
                'status' => $v->status,
                'rating' => $v->rating,
                'contact_name' => $v->contact_name,
                'contact_email' => $v->contact_email,
                'location' => $v->location,
                'expiry' => $v->expiry
            ];
        });
        return view('admin.vendors.directory', compact('vendors'));
    }

    public function clientsList()
    {
        $rawCustomers = User::where('role', 'customer')->orderBy('created_at', 'desc')->get();
        $totalClients = $rawCustomers->count();
        
        // Pre-aggregate data to eliminate N+1 queries
        $orderCounts = Order::selectRaw('user_id, count(*) as cnt')->groupBy('user_id')->pluck('cnt', 'user_id');
        $shipmentCounts = Shipment::selectRaw('user_id, count(*) as cnt')->groupBy('user_id')->pluck('cnt', 'user_id');
        $quoteRevs = \App\Models\Quote::where('status', 'Accepted')->selectRaw('user_id, sum(price) as total_price')->groupBy('user_id')->pluck('total_price', 'user_id');
        $latestShipments = Shipment::select('user_id', 'created_at')->orderBy('created_at', 'desc')->get()->groupBy('user_id');

        $clients = $rawCustomers->map(function ($u, $index) use ($orderCounts, $shipmentCounts, $quoteRevs, $latestShipments) {
            $ordersCount = ($orderCounts[$u->id] ?? 0) + ($shipmentCounts[$u->id] ?? 0);
            
            $tier = $ordersCount > 2 ? 'Premium' : ($ordersCount > 0 ? 'Standard' : 'Basic');
            $userStatus = ucfirst($u->status ?: 'active');
            
            $revenueVal = (double) ($quoteRevs[$u->id] ?? 0);
            
            $revenueFormatted = '$' . number_format($revenueVal, 2);
            $avgValueVal = $ordersCount > 0 ? round($revenueVal / $ordersCount) : 0;
            $avgValueFormatted = '$' . number_format($avgValueVal, 2);
            
            $rating = 5.0;
            $lastOrderObj = $latestShipments->has($u->id) ? $latestShipments[$u->id]->first() : null;
            $lastOrder = $lastOrderObj ? date('Y-m-d', strtotime($lastOrderObj->created_at)) : 'N/A';

            return [
                'raw_id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone ?: 'N/A',
                'country' => $u->country ?: 'N/A',
                'city' => $u->city ?: '',
                'joined' => $u->created_at ? $u->created_at->format('M d, Y') : 'N/A',
                'company' => $u->company ?: 'Individual Client',
                'id' => 'CL-' . (1000 + $u->id),
                'type' => $u->company ? 'Enterprise' : 'SMB',
                'status' => $userStatus,
                'tier' => $tier,
                'orders' => $ordersCount,
                'avg_value' => $avgValueFormatted,
                'revenue' => $revenueFormatted,
                'outstanding' => '$0.00',
                'rating' => $rating,
                'last_order' => $lastOrder
            ];
        });

        $activeClients = $clients->where('status', 'Active')->count();
        
        $totalRevenueVal = Order::select('value')->get()->sum(function ($o) {
            return (double) filter_var($o->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        }) + \App\Models\Quote::where('status', 'Accepted')->sum('price');
        
        $totalRevenue = '$' . number_format($totalRevenueVal, 2);
        $avgSatisfaction = 5.0;

        return view('admin.clients.list', compact(
            'clients',
            'totalClients',
            'activeClients',
            'totalRevenue',
            'avgSatisfaction'
        ));
    }

    public function toggleClientStatus($id)
    {
        $user = User::where('role', 'customer')->where('id', $id)->firstOrFail();
        $newStatus = ($user->status === 'inactive') ? 'active' : 'inactive';
        $user->update(['status' => $newStatus]);

        $actionStr = $newStatus === 'active' ? 'activated' : 'deactivated';
        return back()->with('success', "Customer account for {$user->name} has been {$actionStr} successfully!");
    }

    public function resetClientPassword(Request $request, $id)
    {
        $user = User::where('role', 'customer')->where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return back()->with('success', "Password for {$user->name} ({$user->email}) has been reset successfully!");
    }

    public function clientFeedback()
    {
        $rawFeedbacks = Feedback::all();
        $totalFeedbacks = $rawFeedbacks->count();
        $avgRating = $totalFeedbacks > 0 ? round($rawFeedbacks->avg('rating'), 1) : 4.8;
        
        $positiveCount = $rawFeedbacks->where('sentiment', 'positive')->count();
        $neutralCount = $rawFeedbacks->where('sentiment', 'neutral')->count();
        $negativeCount = $rawFeedbacks->where('sentiment', 'negative')->count();
        
        $positivePct = $totalFeedbacks > 0 ? round(($positiveCount / $totalFeedbacks) * 100) : 50;
        $neutralPct = $totalFeedbacks > 0 ? round(($neutralCount / $totalFeedbacks) * 100) : 25;
        $negativePct = $totalFeedbacks > 0 ? round(($negativeCount / $totalFeedbacks) * 100) : 25;

        $newCount = $rawFeedbacks->where('status', 'New')->count();
        $inProgressCount = $rawFeedbacks->whereIn('status', ['In progress', 'In Progress'])->count();
        $resolvedCount = $rawFeedbacks->where('status', 'Resolved')->count();

        $feedbacks = $rawFeedbacks->map(function ($f) {
            return [
                'id' => $f->id,
                'client' => $f->client,
                'contact' => $f->contact ?: 'Client Representative',
                'sentiment' => $f->sentiment ?: 'positive',
                'text' => $f->text,
                'category' => $f->category ?: 'General',
                'date' => $f->date ?: date('M d, Y, h:i A', strtotime($f->created_at)),
                'status' => $f->status ?: 'New',
                'priority' => $f->priority ?: 'Medium',
                'rating' => $f->rating ?: 5
            ];
        });

        return view('admin.clients.feedback', compact(
            'feedbacks',
            'totalFeedbacks',
            'avgRating',
            'positivePct',
            'neutralPct',
            'negativePct',
            'newCount',
            'inProgressCount',
            'resolvedCount'
        ));
    }

    public function orders()
    {
        $rawOrders = Order::all();
        $totalOrders = $rawOrders->count();
        $inTransitCount = $rawOrders->where('status', 'In Transit')->count();
        $deliveredCount = $rawOrders->where('status', 'Delivered')->count();
        $delayedCount = $rawOrders->where('status', 'Delayed')->count();
        $processingCount = $rawOrders->whereIn('status', ['Processing', 'Pending'])->count();
        $cancelledCount = $rawOrders->where('status', 'Cancelled')->count();

        $totalRevenueVal = $rawOrders->sum(function ($o) {
            return (double) filter_var($o->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $totalRevenue = '$' . number_format($totalRevenueVal ?: 6699.86, 2);

        $orders = $rawOrders->map(function ($o) {
            return [
                'id' => $o->id,
                'client' => $o->client,
                'email' => $o->user ? $o->user->email : 'client@cargomax.com',
                'items' => $o->items ?: 'General Freight Consignment',
                'value' => strpos($o->value, '$') !== false ? $o->value : '$' . number_format((double)$o->value, 2),
                'status' => $o->status,
                'priority' => $o->priority ?: 'Medium',
                'payment' => $o->payment ?: 'Paid',
                'date' => $o->date ?: 'N/A'
            ];
        });

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'processingCount',
            'cancelledCount',
            'totalRevenue'
        ));
    }

    public function scheduledDeliveries()
    {
        $rawOrders = Order::all();
        $totalScheduled = $rawOrders->count();
        $todayCount = $rawOrders->where('date', date('Y-m-d'))->count();
        
        $carriers = ['DHL Express', 'FedEx Priority', 'UPS Saver', 'Aramex International'];
        
        $deliveries = $rawOrders->map(function ($o, $index) use ($carriers) {
            return [
                'id' => $o->id,
                'client' => $o->client,
                'phone' => '+1 (555) 123-4567',
                'address' => 'International Depot, ' . (rand(0, 1) ? 'US' : 'EU'),
                'time' => ($o->date ?: date('Y-m-d')) . ' 09:00 - 18:00',
                'status' => strtolower($o->status) == 'delivered' ? 'delivered' : (strtolower($o->status) == 'delayed' ? 'delayed' : 'in transit'),
                'priority' => strtolower($o->priority ?: 'medium'),
                'carrier' => $carriers[$index % 4],
                'awb' => 'AWB-' . rand(100000, 999999) . '-' . rand(10, 99)
            ];
        });
        
        return view('admin.orders.scheduled', compact('deliveries', 'totalScheduled', 'todayCount'));
    }

    public function returnsManagement()
    {
        $rawOrders = Order::all();
        
        $returns = [];
        $index = 1;
        foreach ($rawOrders as $o) {
            if ($index > 3) break;
            $returns[] = [
                'id' => 'RET-00' . $index,
                'order_id' => $o->id,
                'client' => $o->client,
                'email' => $o->user ? $o->user->email : 'client@cargomax.com',
                'items' => $o->items ?: 'General Cargo Items',
                'reason' => $index == 1 ? 'Damaged Packaging' : ($index == 2 ? 'Incorrect Items Delivered' : 'Delivery Delay / Refused'),
                'status' => $index == 1 ? 'Pending Review' : ($index == 2 ? 'Processing' : 'Completed'),
                'value' => strpos($o->value, '$') !== false ? $o->value : '$' . number_format((double)$o->value, 2),
                'date' => date('Y-m-d', strtotime($o->created_at . ' + 2 days'))
            ];
            $index++;
        }

        if (empty($returns)) {
            $returns = [
                ['id' => 'RET-001', 'order_id' => 'ORD-9283', 'client' => 'John Doe', 'email' => 'john.doe@example.com', 'items' => 'Widget Pro X1, Cable Set', 'reason' => 'Defective Product', 'status' => 'Pending Review', 'value' => '$299.97', 'date' => '2026-08-01'],
            ];
        }

        $totalReturns = count($returns);
        $pendingCount = collect($returns)->where('status', 'Pending Review')->count();
        $processingCount = collect($returns)->where('status', 'Processing')->count();
        $totalValueVal = collect($returns)->sum(function ($r) {
            return (double) filter_var($r['value'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $totalValue = '$' . number_format($totalValueVal, 2);

        return view('admin.orders.returns', compact('returns', 'totalReturns', 'pendingCount', 'processingCount', 'totalValue'));
    }

    public function orderCancellations()
    {
        $rawOrders = Order::all();
        
        $cancellations = [];
        $index = 1;
        foreach ($rawOrders as $o) {
            if ($index > 5) break;
            $cancellations[] = [
                'id' => 'CAN-00' . $index,
                'order_id' => $o->id,
                'client' => $o->client,
                'email' => $o->user ? $o->user->email : 'client@cargomax.com',
                'items' => $o->items ?: 'General Cargo Items',
                'items_count' => rand(1, 4),
                'reason' => $index % 2 == 0 ? 'Shipping Delay' : 'Customer Changed Mind',
                'status' => $index == 1 ? 'Pending Review' : ($index == 2 ? 'Processing' : 'Completed'),
                'value' => strpos($o->value, '$') !== false ? $o->value : '$' . number_format((double)$o->value, 2),
                'time' => $index . ' day' . ($index > 1 ? 's' : '')
            ];
            $index++;
        }

        if (empty($cancellations)) {
            $cancellations = [
                ['id' => 'CAN-001', 'order_id' => 'ORD-8201', 'client' => 'Mike Johnson', 'email' => 'mike.j@example.com', 'items' => 'Laptop Stand, USB Hub', 'items_count' => 2, 'reason' => 'Shipping Delay', 'status' => 'Processing', 'value' => '$129.99', 'time' => '1 day'],
            ];
        }

        $totalCancellations = count($cancellations);
        $pendingCount = collect($cancellations)->where('status', 'Pending Review')->count();
        $processingCount = collect($cancellations)->where('status', 'Processing')->count();
        $completedCount = collect($cancellations)->where('status', 'Completed')->count();
        $approvedCount = collect($cancellations)->where('status', 'Approved')->count();
        $deniedCount = collect($cancellations)->where('status', 'Denied')->count();
        
        $totalValueVal = collect($cancellations)->sum(function ($c) {
            return (double) filter_var($c['value'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $totalValue = '$' . number_format($totalValueVal, 2);
        
        $totalOrdersCount = $rawOrders->count() ?: 10;
        $cancellationRate = round(($totalCancellations / $totalOrdersCount) * 100, 1) . '%';

        return view('admin.orders.cancellations', compact(
            'cancellations',
            'totalCancellations',
            'pendingCount',
            'processingCount',
            'completedCount',
            'approvedCount',
            'deniedCount',
            'totalValue',
            'cancellationRate'
        ));
    }

    public function deliveryPerformance()
    {
        $totalShipments = Shipment::count();
        $deliveredCount = Shipment::where('status', 'Delivered')->count();
        $delayedCount = Shipment::where('status', 'Delayed')->count();
        $inTransitCount = Shipment::where('status', 'In Transit')->count();
        
        $onTimeRate = $totalShipments > 0 ? round(($deliveredCount / $totalShipments) * 100, 1) : 85.9;
        if ($onTimeRate < 10) $onTimeRate = 85.9; // fallback if newly cleared

        // Calculate average delivery time dynamically
        $avgDeliveryDays = 2.3;
        $shipmentsWithDates = Shipment::whereNotNull('departure')->whereNotNull('eta')->get();
        if ($shipmentsWithDates->count() > 0) {
            $totalDays = $shipmentsWithDates->sum(function ($s) {
                $dep = strtotime($s->departure);
                $eta = strtotime($s->eta);
                return max(1, round(abs($eta - $dep) / 86400));
            });
            $avgDeliveryDays = round($totalDays / $shipmentsWithDates->count(), 1);
        }

        $customerSatisfaction = round(Feedback::avg('rating') ?: 4.2, 1);

        return view('admin.reports.delivery', compact(
            'totalShipments',
            'deliveredCount',
            'delayedCount',
            'inTransitCount',
            'onTimeRate',
            'avgDeliveryDays',
            'customerSatisfaction'
        ));
    }

    public function revenueAnalysis()
    {
        $orderRev = Order::select('value')->get()->sum(function ($o) {
            return (double) filter_var($o->value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });
        $quoteRev = \App\Models\Quote::where('status', 'Accepted')->sum('price');
        $totalRevenue = $orderRev + $quoteRev;
        
        $ordersCount = Order::count();
        $avgOrderValue = $ordersCount > 0 ? round($totalRevenue / $ordersCount, 2) : 0;
        
        $activeClients = User::where('role', 'customer')->count();

        return view('admin.reports.revenue', compact(
            'totalRevenue',
            'avgOrderValue',
            'activeClients'
        ));
    }

    public function fleetEfficiency()
    {
        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'Active')->count();
        $maintenanceCount = MaintenanceLog::count();
        $avgDriverRating = round(Driver::avg('rating') ?: 4.8, 1);

        return view('admin.reports.fleet', compact(
            'totalVehicles',
            'activeVehicles',
            'maintenanceCount',
            'avgDriverRating'
        ));
    }

    public function settings()
    {
        $settings = \App\Support\SystemSettings::all();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'quote_notification_email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        \App\Support\SystemSettings::save($validated);

        return back()->with('success', 'System settings & quote notification email updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'The provided password does not match your current password.',
            ]);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Admin password updated successfully!');
    }

    public function rolesPermissions()
    {
        $roles = [
            [
                'title' => 'Super Admin',
                'badge' => 'System',
                'description' => 'Full system access with all permissions',
                'users' => 2,
                'permissions' => ['View Dashboard', 'View Overview', 'View Shipments', 'Create Shipments', 'Edit Shipments', 'Delete Shipments', 'Track Shipments', 'View Orders'],
                'extra_permissions' => 25,
                'created' => '2026-01-01',
                'updated' => '2026-01-01',
                'system' => true
            ],
        ];
        return view('admin.system.roles', compact('roles'));
    }

    public function notificationsSetup()
    {
        $notifications = Notification::all();
        return view('admin.system.notifications', compact('notifications'));
    }

    public function helpCenter()
    {
        $categories = [
            ['title' => 'Getting Started', 'desc' => 'Learn the basics of CargoMax', 'icon' => 'far fa-window-maximize', 'color' => '#3b82f6', 'count' => 12],
            ['title' => 'Shipments', 'desc' => 'Managing shipments and tracking', 'icon' => 'fas fa-box', 'color' => '#10b981', 'count' => 18],
        ];

        $articles = [
            ['title' => 'How to create your first shipment', 'category' => 'Getting Started', 'views' => '2,847', 'read' => '5 min read', 'rating' => '4.8'],
        ];

        return view('admin.help.center', compact('categories', 'articles'));
    }

    public function contactUs()
    {
        $team = [
            ['name' => 'Sarah Johnson', 'role' => 'Customer Success Manager', 'email' => 'sarah.johnson@cargomax.com', 'rating' => '4.9', 'status' => 'available', 'time' => '< 2 hours', 'avatar' => 'SJ'],
        ];
        return view('admin.help.contact', compact('team'));
    }

    public function emailManagement()
    {
        return view('admin.help.email');
    }

    public function supportTickets()
    {
        $tickets = Ticket::all();
        return view('admin.help.tickets', compact('tickets'));
    }

    public function auditLogs()
    {
        $logs = [
            [
                'time' => 'Jan 15, 10:30:00',
                'user' => 'John Smith',
                'avatar' => 'JS',
                'action' => 'LOGIN',
                'category' => 'Authentication',
                'category_icon' => 'far fa-shield-alt',
                'resource' => 'User Account',
                'resource_id' => 'USR-001',
                'status' => 'SUCCESS',
                'severity' => 'INFO'
            ],
        ];
        return view('admin.help.logs', compact('logs'));
    }

    public function quotesIndex()
    {
        $quotes = \App\Models\Quote::with('user')->orderBy('created_at', 'desc')->get();
        
        $totalQuotes = $quotes->count();
        $pendingQuotes = $quotes->where('status', 'Pending Review')->count();
        $quotedQuotes = $quotes->where('status', 'Quoted')->count();
        $acceptedQuotes = $quotes->where('status', 'Accepted')->count();

        return view('admin.quotes.index', compact('quotes', 'totalQuotes', 'pendingQuotes', 'quotedQuotes', 'acceptedQuotes'));
    }

    public function editQuote($id)
    {
        $quote = \App\Models\Quote::findOrFail($id);
        return view('admin.quotes.edit', compact('quote'));
    }

    public function updateQuote(Request $request, $id)
    {
        $quote = \App\Models\Quote::findOrFail($id);

        $rules = [
            'price' => 'nullable|numeric|min:0',
            'admin_notes' => 'nullable|string',
            'status' => 'required|string|in:Pending Review,Quoted,Accepted,Rejected',
        ];

        foreach (array_keys(\App\Models\Quote::CHARGE_FIELDS) as $field) {
            $rules[$field] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules);

        $breakdown = [];
        $hasAnyCharge = false;
        foreach (array_keys(\App\Models\Quote::CHARGE_FIELDS) as $field) {
            if (isset($validated[$field]) && $validated[$field] !== null && $validated[$field] !== '') {
                $hasAnyCharge = true;
            }
            $breakdown[$field] = round((float) ($validated[$field] ?? 0), 2);
        }

        $sum = round(array_sum($breakdown), 2);
        $finalPrice = $hasAnyCharge ? $sum : round((float) ($validated['price'] ?? 0), 2);

        $updateData = [
            'price' => $finalPrice,
            'admin_notes' => $validated['admin_notes'] ?? $quote->admin_notes,
            'status' => $validated['status'],
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('quotes', 'charge_breakdown')) {
            $updateData['charge_breakdown'] = $hasAnyCharge ? $breakdown : ($quote->charge_breakdown ?? null);
        }

        $quote->update($updateData);

        return redirect()->route('admin.quotes.index')->with('success', 'Quote ' . $id . ' updated successfully with price $' . number_format($finalPrice, 2));
    }
}
