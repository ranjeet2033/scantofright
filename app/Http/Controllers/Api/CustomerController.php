<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\Quote;
use App\Models\Ticket;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Get all shipments for the authenticated customer with complete statistics and pagination.
     */
    public function shipments(Request $request)
    {
        $userId = $request->user()->id;

        // Base query for this customer's shipments
        $baseQuery = Shipment::where('user_id', $userId);

        // Calculate accurate overall statistics for the customer
        $allCustomerShipments = (clone $baseQuery)->get();
        $totalCount = $allCustomerShipments->count();

        $transitCount = $allCustomerShipments->filter(function ($s) {
            $st = strtolower($s->status ?? '');
            return str_contains($st, 'transit') || str_contains($st, 'active') || str_contains($st, 'dispatched');
        })->count();

        $deliveredCount = $allCustomerShipments->filter(function ($s) {
            $st = strtolower($s->status ?? '');
            return str_contains($st, 'delivered') || str_contains($st, 'completed') || str_contains($st, 'received');
        })->count();

        $delayedCount = $allCustomerShipments->filter(function ($s) {
            $st = strtolower($s->status ?? '');
            return str_contains($st, 'delayed') || (!empty($s->delay_hours) && $s->delay_hours > 0);
        })->count();

        $pendingCount = $allCustomerShipments->filter(function ($s) {
            $st = strtolower($s->status ?? '');
            return str_contains($st, 'pending') || str_contains($st, 'submitted') || str_contains($st, 'processing') || str_contains($st, 'customs');
        })->count();

        // Query with filters
        $query = clone $baseQuery;

        // Optional search filter
        if ($search = $request->query('search')) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('tracking_num', 'LIKE', "%{$search}%")
                  ->orWhere('origin', 'LIKE', "%{$search}%")
                  ->orWhere('destination', 'LIKE', "%{$search}%")
                  ->orWhere('client', 'LIKE', "%{$search}%");
            });
        }

        // Optional status filter
        if ($status = $request->query('status')) {
            $status = trim($status);
            if (strtolower($status) !== 'all') {
                if (strtolower($status) === 'in transit') {
                    $query->where(function ($q) {
                        $q->where('status', 'In Transit')
                          ->orWhere('status', 'LIKE', '%transit%')
                          ->orWhere('status', 'LIKE', '%active%');
                    });
                } elseif (strtolower($status) === 'delivered') {
                    $query->where(function ($q) {
                        $q->where('status', 'Delivered')
                          ->orWhere('status', 'LIKE', '%delivered%')
                          ->orWhere('status', 'LIKE', '%completed%');
                    });
                } elseif (strtolower($status) === 'delayed') {
                    $query->where(function ($q) {
                        $q->where('status', 'Delayed')
                          ->orWhere('delay_hours', '>', 0);
                    });
                } else {
                    $query->where('status', $status);
                }
            }
        }

        // Optional mode filter
        if ($mode = $request->query('mode')) {
            $mode = trim($mode);
            if (strtolower($mode) !== 'all') {
                $query->where('type', 'LIKE', "%{$mode}%");
            }
        }

        $filteredTotal = (clone $query)->count();

        // Pagination
        $perPage = (int)$request->query('per_page', 10);
        if ($perPage <= 0) $perPage = 10;
        $currentPage = (int)$request->query('page', 1);
        if ($currentPage <= 0) $currentPage = 1;

        $lastPage = (int)ceil($filteredTotal / $perPage);
        if ($lastPage <= 0) $lastPage = 1;

        $shipments = $query->orderBy('created_at', 'desc')
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Map shipments with standard identifiers matching web software
        $mappedShipments = $shipments->map(function ($s) {
            $digits = preg_replace('/[^0-9]/', '', (string)($s->tracking_num ?: $s->id));
            $awbNumber = 'AWB-' . (!empty($digits) ? $digits : strtoupper(substr(md5($s->id), 0, 8)));

            $rawVal = $s->value ?: ($s->cargo_value ? ('$' . number_format((double)$s->cargo_value, 2)) : '$25,000.00');
            $numericVal = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$rawVal), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $formattedRupee = '$' . number_format($numericVal > 0 ? $numericVal : 25000, 2);

            return [
                'id' => $s->id,
                'tracking_id' => $s->id,
                'tracking_num' => $s->tracking_num ?: ('TRK' . $digits),
                'awb_number' => $awbNumber,
                'user_id' => $s->user_id,
                'client' => $s->client ?: 'Customer Shipment',
                'origin' => $s->origin,
                'destination' => $s->destination,
                'departure' => $s->departure ?: ($s->created_at ? $s->created_at->format('Y-m-d') : null),
                'eta' => $s->eta,
                'status' => $s->status ?: 'Pending',
                'type' => $s->type ?: 'Air Freight',
                'transport_mode' => $s->type ?: 'Air Freight',
                'weight' => $s->weight,
                'cargo_value' => $formattedRupee,
                'value' => $formattedRupee,
                'notes' => $s->notes,
                'delay_hours' => $s->delay_hours,
                'created_at' => $s->created_at ? $s->created_at->toIso8601String() : null,
                'updated_at' => $s->updated_at ? $s->updated_at->toIso8601String() : null,
            ];
        });

        $statistics = [
            'total' => $totalCount,
            'in_transit' => $transitCount,
            'delivered' => $deliveredCount,
            'delayed' => $delayedCount,
            'pending' => $pendingCount,
        ];

        $pagination = [
            'current_page' => $currentPage,
            'per_page' => $perPage,
            'total' => $filteredTotal,
            'last_page' => $lastPage,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'shipments' => $mappedShipments,
                'statistics' => $statistics,
                'pagination' => $pagination,
            ],
            // Backward-compatible properties at root
            'shipments' => $mappedShipments,
            'statistics' => $statistics,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Get complete ISO 3166-1 country and territory master dataset.
     */
    public function countries(Request $request)
    {
        $query = Country::query();

        // Optional search filter by name, ISO-2, ISO-3 or calling code
        if ($search = $request->query('search')) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('official_name', 'LIKE', "%{$search}%")
                  ->orWhere('iso_2', 'LIKE', "{$search}%")
                  ->orWhere('iso_3', 'LIKE', "{$search}%")
                  ->orWhere('calling_code', 'LIKE', "%{$search}%");
            });
        }

        // Optional region filter
        if ($region = $request->query('region')) {
            $query->where('region', $region);
        }

        $countries = $query->orderBy('name', 'asc')->get();

        return response()->json([
            'success' => true,
            'total' => $countries->count(),
            'data' => $countries
        ]);
    }

    /**
     * Search shipment by Shipment ID, Internal Tracking ID, or AWB Number.
     */
    private function findShipmentByQuery($trackingNumber)
    {
        $term = trim((string)$trackingNumber);
        if (empty($term)) {
            return null;
        }

        // 1. Direct exact match on tracking_num or id
        $shipment = Shipment::where('tracking_num', $term)
            ->orWhere('id', $term)
            ->first();

        if ($shipment) {
            return $shipment;
        }

        // 2. Strip "Declaration #" or "Declaration" prefixes if present
        $cleanedTerm = preg_replace('/^Declaration\s*#?\s*/i', '', $term);
        $cleanedTerm = trim($cleanedTerm);

        $shipment = Shipment::where('tracking_num', $cleanedTerm)
            ->orWhere('id', $cleanedTerm)
            ->first();

        if ($shipment) {
            return $shipment;
        }

        // 3. Strip standard prefixes: AWB-, AWB, TRK-, TRK, SHP-, SHP, SH-, SH, #
        $clean = preg_replace('/^(AWB-?|TRK-?|SHP-?|SH-?|#)/i', '', $cleanedTerm);
        $clean = trim($clean);

        if (!empty($clean)) {
            $shipment = Shipment::where('tracking_num', 'LIKE', '%' . $clean . '%')
                ->orWhere('id', 'LIKE', '%' . $clean . '%')
                ->first();

            if ($shipment) {
                return $shipment;
            }

            // Also match against common formatted variants
            $shipment = Shipment::where('tracking_num', 'TRK-' . $clean)
                ->orWhere('tracking_num', 'TRK' . $clean)
                ->orWhere('id', 'SHP-' . $clean)
                ->orWhere('id', 'SH-' . $clean)
                ->orWhere('id', 'SHP' . $clean)
                ->first();

            if ($shipment) {
                return $shipment;
            }
        }

        // 4. Extract any pattern like SH-\d+ or TRK\d+ or digits
        if (preg_match('/(SH-\d+|TRK\d+|\d{4,})/i', $term, $matches)) {
            $matchedCode = $matches[1];
            $shipment = Shipment::where('tracking_num', 'LIKE', '%' . $matchedCode . '%')
                ->orWhere('id', 'LIKE', '%' . $matchedCode . '%')
                ->first();
        }

        return $shipment;
    }

    /**
     * Build rich, dynamic shipment tracking payload based on actual database records.
     * Always returns full deterministic lifecycle milestones with active/completed/delayed states.
     */
    private function buildShipmentTrackingData(Shipment $shipment): array
    {
        // 1. AWB Number normalization
        $digits = preg_replace('/[^0-9]/', '', (string)($shipment->tracking_num ?: $shipment->id));
        $awbNumber = 'AWB-' . (!empty($digits) ? $digits : strtoupper(substr(md5($shipment->id), 0, 8)));

        // 2. Normalize Status & Stage
        $statusLower = strtolower(trim((string)$shipment->status));
        $isDelivered = in_array($statusLower, ['delivered', 'completed', 'received']);
        $isDelayed = in_array($statusLower, ['delayed', 'hold', 'exception']);

        // Determine current lifecycle stage index (1 to 8)
        // 1: booking_confirmed, 2: received_origin, 3: processing, 4: dispatched, 5: in_transit, 6: customs_clearance, 7: out_for_delivery, 8: delivered
        $stageIndex = 2; // Default for Pending/Draft
        if ($isDelivered) {
            $stageIndex = 8;
        } elseif ($statusLower === 'out for delivery') {
            $stageIndex = 7;
        } elseif (in_array($statusLower, ['customs clearance', 'customs'])) {
            $stageIndex = 6;
        } elseif (in_array($statusLower, ['in transit', 'on the way', 'en route'])) {
            $stageIndex = 5;
        } elseif ($isDelayed) {
            $stageIndex = 5; // delayed en route
        } elseif ($statusLower === 'dispatched') {
            $stageIndex = 4;
        } elseif ($statusLower === 'processing') {
            $stageIndex = 3;
        } elseif (in_array($statusLower, ['pending', 'draft', 'submitted', 'new'])) {
            $stageIndex = 2;
        }

        // Progress computation
        if ($shipment->progress !== null && (int)$shipment->progress > 0) {
            $progress = min(100, max(0, (int)$shipment->progress));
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

        $actualDelivery = $isDelivered
            ? ($shipment->updated_at ? $shipment->updated_at->format('Y-m-d H:i:s') : ($shipment->eta ?: now()->format('Y-m-d H:i:s')))
            : null;

        // Base timestamps
        $createdAt = $shipment->created_at ? Carbon::parse($shipment->created_at) : Carbon::now()->subDays(3);
        $departureDate = $shipment->departure ? Carbon::parse($shipment->departure) : $createdAt->copy()->addDay();
        $etaDate = $shipment->eta ? Carbon::parse($shipment->eta) : $departureDate->copy()->addDays(2);
        $updatedAt = $shipment->updated_at ? Carbon::parse($shipment->updated_at) : Carbon::now();

        // 3. Build Full 8-Stage Lifecycle Milestones
        $timeline = [];

        // Milestone 1: Booking Confirmed (Stage 1) - Always completed for confirmed database shipments
        $timeline[] = [
            'title' => 'Booking Confirmed',
            'status_key' => 'booking_confirmed',
            'status' => 'completed',
            'completed' => true,
            'active' => false,
            'is_delayed' => false,
            'location' => $shipment->origin ?: 'Origin Facility',
            'timestamp' => $createdAt->format('Y-m-d H:i:s'),
            'date' => $createdAt->format('M d, Y h:i A'),
            'date_formatted' => $createdAt->format('M d, Y h:i A'),
            'description' => "Booking confirmed for " . ($shipment->client ?: 'Consignee') . " via " . ($shipment->type ?: 'Freight') . ". Waybill documentation initialized.",
            'icon' => 'checkmark-circle',
        ];

        // Milestone 2: Received at Origin Hub (Stage 2)
        $m2Status = ($stageIndex === 2 && !$isDelayed) ? 'active' : ($stageIndex > 2 ? 'completed' : 'pending');
        $m2Time = $createdAt->copy()->addMinutes(45);
        $timeline[] = [
            'title' => 'Received at Origin Hub',
            'status_key' => 'received_origin',
            'status' => $m2Status,
            'completed' => ($stageIndex > 2),
            'active' => ($m2Status === 'active'),
            'is_delayed' => false,
            'location' => $shipment->origin ?: 'Origin Freight Terminal',
            'timestamp' => $m2Time->format('Y-m-d H:i:s'),
            'date' => $m2Time->format('M d, Y h:i A'),
            'date_formatted' => $m2Time->format('M d, Y h:i A'),
            'description' => "Cargo accepted at origin freight terminal (" . ($shipment->origin ?: 'Origin Terminal') . "). Initial weight & barcode scan verified.",
            'icon' => 'cube',
        ];

        // Milestone 3: Processing & Export Clearance (Stage 3)
        $m3Status = ($stageIndex === 3 && !$isDelayed) ? 'active' : ($stageIndex > 3 ? 'completed' : 'pending');
        $m3Time = $createdAt->copy()->addHours(2);
        $timeline[] = [
            'title' => 'Processing & Clearance',
            'status_key' => 'processing',
            'status' => $m3Status,
            'completed' => ($stageIndex > 3),
            'active' => ($m3Status === 'active'),
            'is_delayed' => false,
            'location' => $shipment->origin ?: 'Origin Customs Station',
            'timestamp' => $m3Time->format('Y-m-d H:i:s'),
            'date' => ($stageIndex >= 3) ? $m3Time->format('M d, Y h:i A') : 'Scheduled',
            'date_formatted' => ($stageIndex >= 3) ? $m3Time->format('M d, Y h:i A') : 'Scheduled',
            'description' => "Cargo weighed (" . ($shipment->weight ? $shipment->weight : 'Standard load') . "), security screened, and export documentation cleared.",
            'icon' => 'shield-checkmark',
        ];

        // Milestone 4: Dispatched from Hub (Stage 4)
        $m4Status = ($stageIndex === 4 && !$isDelayed) ? 'active' : ($stageIndex > 4 ? 'completed' : 'pending');
        $m4Time = $departureDate->copy()->setTime(8, 30);
        $timeline[] = [
            'title' => 'Dispatched from Hub',
            'status_key' => 'dispatched',
            'status' => $m4Status,
            'completed' => ($stageIndex > 4),
            'active' => ($m4Status === 'active'),
            'is_delayed' => false,
            'location' => $shipment->origin ?: 'Departure Hub',
            'timestamp' => $m4Time->format('Y-m-d H:i:s'),
            'date' => ($stageIndex >= 4) ? $m4Time->format('M d, Y h:i A') : 'Estimated: ' . $departureDate->format('M d, Y'),
            'date_formatted' => ($stageIndex >= 4) ? $m4Time->format('M d, Y h:i A') : 'Estimated: ' . $departureDate->format('M d, Y'),
            'description' => "Consignment departed origin terminal on " . ($shipment->type ?: 'Transit') . " route assigned to carrier " . ($shipment->driver ?: 'Fleet Operations') . ".",
            'icon' => 'paper-plane',
        ];

        // Milestone 5: In Transit (Stage 5)
        $m5Status = $isDelayed ? 'delayed' : (($stageIndex === 5) ? 'active' : ($stageIndex > 5 ? 'completed' : 'pending'));
        $m5Time = $departureDate->copy()->addHours(6);
        $inTransitDesc = $isDelayed
            ? "Transit delay hold: " . ($shipment->cause ?: ($shipment->delay_hours ? $shipment->delay_hours . ' hrs operational hold' : 'Delay reported en route')) . ". Revised ETA: " . ($shipment->eta ?: 'Pending')
            : "Consignment in transit towards " . ($shipment->destination ?: 'Destination') . ". Live telemetry active (" . $progress . "% completed).";

        $timeline[] = [
            'title' => $isDelayed ? 'Transit Delay Reported' : 'In Transit',
            'status_key' => 'in_transit',
            'status' => $m5Status,
            'completed' => ($stageIndex > 5 && !$isDelayed),
            'active' => ($m5Status === 'active' || $m5Status === 'delayed'),
            'is_delayed' => $isDelayed,
            'location' => 'En Route / Transit Corridor',
            'timestamp' => $m5Time->format('Y-m-d H:i:s'),
            'date' => ($stageIndex >= 5 || $isDelayed) ? $m5Time->format('M d, Y h:i A') : 'In Transit Pipeline',
            'date_formatted' => ($stageIndex >= 5 || $isDelayed) ? $m5Time->format('M d, Y h:i A') : 'In Transit Pipeline',
            'description' => $inTransitDesc,
            'icon' => $isDelayed ? 'alert-circle' : 'navigate',
        ];

        // Milestone 6: Port & Customs Clearance (Stage 6)
        $m6Status = ($stageIndex === 6 && !$isDelayed) ? 'active' : ($stageIndex > 6 ? 'completed' : 'pending');
        $m6Time = $etaDate->copy()->subHours(10);
        $timeline[] = [
            'title' => 'Customs Clearance',
            'status_key' => 'customs_clearance',
            'status' => $m6Status,
            'completed' => ($stageIndex > 6),
            'active' => ($m6Status === 'active'),
            'is_delayed' => false,
            'location' => ($shipment->destination ?: 'Destination') . ' Port Customs',
            'timestamp' => $m6Time->format('Y-m-d H:i:s'),
            'date' => ($stageIndex >= 6) ? $m6Time->format('M d, Y h:i A') : 'Pending Arrival',
            'date_formatted' => ($stageIndex >= 6) ? $m6Time->format('M d, Y h:i A') : 'Pending Arrival',
            'description' => "Import compliance verified, customs clearance granted by border inspection station.",
            'icon' => 'document-text',
        ];

        // Milestone 7: Out for Final Delivery (Stage 7)
        $m7Status = ($stageIndex === 7 && !$isDelayed) ? 'active' : ($stageIndex > 7 ? 'completed' : 'pending');
        $m7Time = $etaDate->copy()->setTime(9, 30);
        $timeline[] = [
            'title' => 'Out for Delivery',
            'status_key' => 'out_for_delivery',
            'status' => $m7Status,
            'completed' => ($stageIndex > 7),
            'active' => ($m7Status === 'active'),
            'is_delayed' => false,
            'location' => ($shipment->destination ?: 'Destination') . ' Hub',
            'timestamp' => $m7Time->format('Y-m-d H:i:s'),
            'date' => ($stageIndex >= 7) ? $m7Time->format('M d, Y h:i A') : 'Scheduled Delivery',
            'date_formatted' => ($stageIndex >= 7) ? $m7Time->format('M d, Y h:i A') : 'Scheduled Delivery',
            'description' => "Package loaded onto delivery vehicle. Courier dispatched for final delivery to recipient.",
            'icon' => 'bicycle',
        ];

        // Milestone 8: Delivered & Signed (Stage 8)
        $m8Status = $isDelivered ? 'completed' : 'pending';
        $m8Time = $updatedAt;
        $timeline[] = [
            'title' => 'Delivered',
            'status_key' => 'delivered',
            'status' => $m8Status,
            'completed' => $isDelivered,
            'active' => false,
            'is_delayed' => false,
            'location' => $shipment->destination ?: 'Destination',
            'timestamp' => $isDelivered ? $m8Time->format('Y-m-d H:i:s') : null,
            'date' => $isDelivered ? $m8Time->format('M d, Y h:i A') : ('Estimated: ' . $etaDate->format('M d, Y')),
            'date_formatted' => $isDelivered ? $m8Time->format('M d, Y h:i A') : ('Estimated: ' . $etaDate->format('M d, Y')),
            'description' => $isDelivered
                ? "Consignment successfully delivered and signed for by consignee at destination."
                : "Scheduled for final handover upon arrival at destination facility.",
            'icon' => 'checkmark-done',
        ];

        $rawTrackingVal = $shipment->value ?: '$25,000.00';
        $numericTrackingVal = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$rawTrackingVal), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $formattedTrackingVal = '$' . number_format($numericTrackingVal > 0 ? $numericTrackingVal : 25000, 2);

        return [
            'id' => $shipment->id,
            'shipment_id' => $shipment->id,
            'tracking_id' => $shipment->tracking_num ?: ('TRK' . $digits),
            'tracking_num' => $shipment->tracking_num ?: ('TRK' . $digits),
            'awb_number' => $awbNumber,
            'status' => $shipment->status,
            'current_status' => $shipment->status,
            'stage_index' => $stageIndex,
            'origin' => $shipment->origin,
            'destination' => $shipment->destination,
            'transport_mode' => $shipment->type ?: 'Air Freight',
            'type' => $shipment->type ?: 'Air Freight',
            'estimated_delivery' => $shipment->eta,
            'eta' => $shipment->eta,
            'actual_delivery' => $actualDelivery,
            'client' => $shipment->client,
            'weight' => $shipment->weight,
            'value' => $formattedTrackingVal,
            'priority' => $shipment->priority,
            'driver' => $shipment->driver ?: 'Operations',
            'progress' => $progress,
            'delay_hours' => $shipment->delay_hours ? (int)$shipment->delay_hours : null,
            'cause' => $shipment->cause,
            'severity' => $shipment->severity,
            'departure' => $shipment->departure,
            'created_at' => $shipment->created_at ? $shipment->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $shipment->updated_at ? $shipment->updated_at->format('Y-m-d H:i:s') : null,
            'timeline' => $timeline,
            'timeline_events' => $timeline,
        ];
    }

    /**
     * Track a specific shipment by ID/Tracking Number (Protected customer endpoint).
     */
    public function trackShipment(Request $request, $trackingNumber)
    {
        $term = trim((string)$trackingNumber);
        if (empty($term) || strlen($term) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid tracking number, Shipment ID, or AWB number.'
            ], 422);
        }

        $shipment = $this->findShipmentByQuery($term);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => "Shipment with identifier '{$term}' was not found in the Scan2Freight logistics registry."
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->buildShipmentTrackingData($shipment)
        ]);
    }

    /**
     * Public tracking endpoint for barcode scanning and quick guest tracking.
     */
    public function trackShipmentPublic($trackingNumber)
    {
        $term = trim((string)$trackingNumber);
        if (empty($term) || strlen($term) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid tracking number, Shipment ID, or AWB number.'
            ], 422);
        }

        $shipment = $this->findShipmentByQuery($term);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => "Package with code '{$term}' was not found in the Scan2Freight logistics registry."
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->buildShipmentTrackingData($shipment)
        ]);
    }

    /**
     * Update an existing shipment/declaration.
     */
    public function updateShipment(Request $request, $id)
    {
        $shipment = Shipment::where('id', $id)->first();

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Declaration not found.'
            ], 404);
        }

        $validated = $request->validate([
            'client' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'type' => 'nullable|string|max:100',
            'weight' => 'nullable|string|max:50',
            'value' => 'nullable|string|max:50',
            'priority' => 'nullable|string|max:50',
        ]);

        $shipment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Declaration updated successfully.',
            'data' => $shipment
        ]);
    }

    /**
     * Delete an existing shipment/declaration.
     */
    public function deleteShipment(Request $request, $id)
    {
        $shipment = Shipment::where('id', $id)->first();

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Declaration not found.'
            ], 404);
        }

        $shipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Declaration deleted successfully.'
        ]);
    }

    /**
     * Register device ID.
     */
    public function registerDevice(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string|max:255',
            'platform' => 'nullable|string|max:50',
        ]);

        $user = Auth::guard('sanctum')->user();
        if ($user) {
            $user->update([
                'device_id' => $request->device_id,
                'device_platform' => $request->input('platform', 'mobile'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Device registered successfully in database.',
            'data' => [
                'device_id' => $request->device_id,
                'status' => 'Verified & Active',
                'registered_at' => now()->format('M d, Y h:i A'),
                'user_id' => $user ? $user->id : null,
                'user_name' => $user ? $user->name : null,
            ]
        ]);
    }

    /**
     * Book a new shipment directly.
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'client' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'type' => 'nullable|string|max:100',
            'weight' => 'nullable|max:50',
            'cargo_value' => 'nullable',
            'notes' => 'nullable|string',
        ]);

        $trackingNum = 'TRK' . rand(10000000, 99999999);
        $shipmentId = 'SH-' . rand(1000, 9999);

        $clientName = $request->filled('client') ? $request->client : ($request->user() ? $request->user()->name : 'Standard Client');
        $status = $request->filled('status') ? $request->status : 'Submitted';
        $type = $request->filled('type') ? $request->type : 'Export';
        $weightStr = $request->filled('weight') ? (string)$request->weight : '120.50 KG';
        if (!str_contains(strtolower($weightStr), 'kg')) {
            $weightStr .= ' KG';
        }

        $valueStr = $request->filled('cargo_value') 
            ? '$' . number_format((double)$request->cargo_value, 2)
            : '$' . number_format(rand(5000, 50000), 2);

        $shipment = Shipment::create([
            'id' => $shipmentId,
            'user_id' => $request->user() ? $request->user()->id : null,
            'tracking_num' => $trackingNum,
            'client' => $clientName,
            'origin' => $request->origin,
            'destination' => $request->destination,
            'departure' => date('Y-m-d'),
            'eta' => date('Y-m-d', strtotime('+4 days')),
            'status' => $status,
            'type' => $type,
            'priority' => 'Standard',
            'value' => $valueStr,
            'weight' => $weightStr,
            'dimensions' => 'Standard Cargo Dimensions',
            'lat' => 40.7128,
            'lng' => -74.0060,
            'driver' => 'Unassigned',
            'progress' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Declaration / Shipment created successfully.',
            'data' => $shipment
        ], 201);
    }

    /**
     * Get all quotes for the authenticated customer.
     */
    public function quotes(Request $request)
    {
        $userId = $request->user()->id;
        $quotes = Quote::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($q) {
                if ($q->price) {
                    $q->price = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$q->price), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                }
                if ($q->cargo_value) {
                    $q->cargo_value = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$q->cargo_value), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                }
                if ($q->ideal_freight) {
                    $q->ideal_freight = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$q->ideal_freight), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                }
                if ($q->accepted_freight) {
                    $q->accepted_freight = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$q->accepted_freight), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                }
                return $q;
            });

        return response()->json([
            'success' => true,
            'data' => $quotes
        ]);
    }

    /**
     * Submit a new quote request from the 3-step mobile wizard or web form.
     */
    public function storeQuote(Request $request)
    {
        // 1. Resolve Origin
        $origin = trim((string)$request->input('origin'));
        if (empty($origin)) {
            $originCity = trim((string)$request->input('origin_city'));
            $originCountry = trim((string)$request->input('origin_country'));
            $origin = trim("{$originCity}, {$originCountry}", ', ');
        }
        if (empty($origin)) {
            return response()->json([
                'success' => false,
                'message' => 'Origin Country and City are required.'
            ], 422);
        }

        // 2. Resolve Destination
        $destination = trim((string)$request->input('destination'));
        if (empty($destination)) {
            $destCity = trim((string)$request->input('destination_city'));
            $destCountry = trim((string)$request->input('destination_country'));
            $destination = trim("{$destCity}, {$destCountry}", ', ');
        }
        if (empty($destination)) {
            return response()->json([
                'success' => false,
                'message' => 'Destination Country and City are required.'
            ], 422);
        }

        // 3. Resolve Mode / Freight Type
        $freightType = $request->input('freight_type') 
            ?: ($request->input('transport_mode') 
            ?: ($request->input('mode') ?: 'Multimodal / Combined Transport'));

        // 4. Resolve Weight (must be > 0)
        $weightRaw = $request->input('weight') 
            ?: ($request->input('total_weight') 
            ?: ($request->input('sea_weight') 
            ?: ($request->input('air_total_weight') ?: '0')));
        $weight = (double) filter_var($weightRaw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        if ($weight <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Total cargo weight must be a positive number greater than 0.'
            ], 422);
        }

        // 5. Dimensions
        $length = $request->input('length') ?: $request->input('sea_length');
        $width = $request->input('width') ?: $request->input('sea_width');
        $height = $request->input('height') ?: $request->input('sea_height');
        $dimensions = trim((string)$request->input('dimensions'));
        if (empty($dimensions)) {
            if ($length && $width && $height) {
                $dimensions = "{$length}x{$width}x{$height} cm";
            } else {
                $dimensions = 'Standard Cargo Dimensions';
            }
        }

        // 6. User and Contact details
        $user = $request->user();
        $contactName = trim((string)($request->input('contact_name') ?: ($user ? $user->name : 'Valued Customer')));
        $contactEmail = trim((string)($request->input('contact_email') ?: ($user ? $user->email : '')));
        $contactPhone = trim((string)($request->input('contact_phone') ?: ($user ? $user->phone : '')));
        $contactCompany = trim((string)($request->input('contact_company') ?: ($user ? $user->company : '')));

        // 7. Structured Description block matching backend specification
        $descParts = [];
        $commodityClass = $request->input('commodity_class') ?: 'General Cargo';
        $commodityDesc = $request->input('specific_description') ?: ($request->input('commodity_description') ?: 'General Merchandise');
        $descParts[] = "Commodity: {$commodityDesc} ({$commodityClass})";

        if ($request->filled('load_type')) {
            $descParts[] = "Load Type: " . $request->input('load_type');
        }
        if ($request->filled('container_type') || $request->filled('sea_container')) {
            $descParts[] = "Container / Package: " . ($request->input('container_type') ?: $request->input('sea_container'));
        }
        if ($request->filled('incoterms')) {
            $descParts[] = "Incoterms: " . $request->input('incoterms');
        }
        if ($request->filled('departure_type') || $request->filled('arrival_type')) {
            $descParts[] = "Routing: " . ($request->input('departure_type') ?: 'Standard') . " -> " . ($request->input('arrival_type') ?: 'Standard');
        }
        if ($request->input('insurance_required') === true || $request->input('insurance_required') === '1' || $request->boolean('insurance_required')) {
            $descParts[] = "Marine & Transit Insurance: Requested";
        }
        if ($request->input('is_oog') === true || $request->input('is_oog') === '1' || $request->boolean('is_oog')) {
            $descParts[] = "Out of Gauge (OOG) / Heavy Lift: Yes";
            if ($request->filled('oog_dim_per_piece')) {
                $descParts[] = "OOG Dimensions per piece: " . $request->input('oog_dim_per_piece');
            }
            if ($request->filled('oog_weight_per_piece')) {
                $descParts[] = "OOG Weight per piece: " . $request->input('oog_weight_per_piece') . " kg";
            }
        }

        $notes = trim((string)($request->input('handling_notes') ?: ($request->input('notes') ?: $request->input('description'))));
        if (!empty($notes) && !str_starts_with($notes, 'Commodity:')) {
            $descParts[] = "Handling Notes: " . $notes;
        }

        $descParts[] = "Contact Name: {$contactName}";
        $descParts[] = "Contact Email: {$contactEmail}";
        if (!empty($contactPhone)) {
            $descParts[] = "Contact Phone: {$contactPhone}";
        }
        if (!empty($contactCompany)) {
            $descParts[] = "Contact Company: {$contactCompany}";
        }

        $finalDescription = implode("\n", $descParts);

        // 8. Handle file attachments (invoice, packing list, or general attachment)
        $attachmentPath = null;
        $file = $request->file('invoice_attachment') ?: ($request->file('attachment') ?: $request->file('packing_list_attachment'));
        if ($file && $file->isValid()) {
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $destinationPath = public_path('uploads/quotes');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $attachmentPath = '/uploads/quotes/' . $filename;
        }

        // 9. Generate unique Quote ID
        $quoteId = 'QT-' . rand(10000, 99999);
        while (Quote::where('id', $quoteId)->exists()) {
            $quoteId = 'QT-' . rand(10000, 99999);
        }

        $cargoValue = (double) filter_var($request->input('cargo_value', 0), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

        $quote = Quote::create([
            'id' => $quoteId,
            'user_id' => $user->id,
            'origin' => $origin,
            'destination' => $destination,
            'freight_type' => $freightType,
            'cargo_value' => $cargoValue,
            'accepted_freight' => $request->input('accepted_freight'),
            'ideal_freight' => $request->input('ideal_freight'),
            'weight' => $weight,
            'dimensions' => $dimensions,
            'description' => $finalDescription,
            'attachment' => $attachmentPath,
            'status' => 'Pending / Awaiting Price',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Quotation request #{$quoteId} submitted successfully.",
            'data' => $quote,
        ], 201);
    }

    /**
     * View detailed quotation information.
     */
    public function showQuote(Request $request, $id)
    {
        $userId = $request->user()->id;
        $quote = Quote::where('user_id', $userId)->where('id', $id)->first();

        if (!$quote) {
            return response()->json([
                'success' => false,
                'message' => "Quotation #{$id} was not found."
            ], 404);
        }

        if ($quote->price) {
            $quote->price = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$quote->price), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        }
        if ($quote->cargo_value) {
            $quote->cargo_value = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$quote->cargo_value), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        }
        if ($quote->ideal_freight) {
            $quote->ideal_freight = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$quote->ideal_freight), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        }
        if ($quote->accepted_freight) {
            $quote->accepted_freight = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$quote->accepted_freight), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        }

        return response()->json([
            'success' => true,
            'data' => $quote
        ]);
    }

    /**
     * Accept a quotation and trigger the existing booking workflow.
     */
    public function acceptQuote(Request $request, $id)
    {
        $userId = $request->user()->id;
        $quote = Quote::where('user_id', $userId)->where('id', $id)->first();

        if (!$quote) {
            return response()->json([
                'success' => false,
                'message' => "Quotation #{$id} was not found."
            ], 404);
        }

        // Prevent duplicate acceptance
        if (strtolower($quote->status) === 'accepted') {
            return response()->json([
                'success' => false,
                'message' => 'This quotation has already been accepted and booked.'
            ], 409);
        }

        // Only quoted / priced requests can be accepted
        if ($quote->status !== 'Quoted' && empty($quote->price)) {
            return response()->json([
                'success' => false,
                'message' => 'Only priced / quoted requests can be accepted by the customer.'
            ], 422);
        }

        // Record customer acceptance date
        $now = Carbon::now();
        $quote->status = 'Accepted';
        $quote->description = ($quote->description ?: '') . "\n[Accepted by customer on " . $now->format('Y-m-d H:i:s') . "]";
        $quote->save();

        // Start the existing booking workflow by creating the confirmed shipment
        $trackingNum = 'TRK' . rand(10000000, 99999999);
        $shipmentId = 'SH-' . rand(1000, 9999);
        $user = $request->user();

        $lat = 40.7128 + (rand(-100, 100) / 50.0);
        $lng = -74.0060 + (rand(-100, 100) / 50.0);

        $shipment = Shipment::create([
            'id' => $shipmentId,
            'user_id' => $userId,
            'tracking_num' => $trackingNum,
            'client' => $user->name,
            'origin' => $quote->origin,
            'destination' => $quote->destination,
            'departure' => date('Y-m-d'),
            'eta' => date('Y-m-d', strtotime('+5 days')),
            'status' => 'Pending',
            'type' => $quote->freight_type ?: 'General Freight',
            'priority' => 'Standard',
            'value' => '$' . number_format($quote->price ?: 0, 2),
            'weight' => ($quote->weight ?: 100) . ' kg',
            'dimensions' => $quote->dimensions ?: 'Standard Cargo Dimensions',
            'lat' => $lat,
            'lng' => $lng,
            'driver' => 'Unassigned',
            'progress' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Quotation accepted and booking created successfully! Tracking ID: ' . $trackingNum,
            'data' => [
                'quote' => $quote,
                'shipment' => $shipment,
                'tracking_number' => $trackingNum,
                'accepted_at' => $now->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    /**
     * Reject a quotation.
     */
    public function rejectQuote(Request $request, $id)
    {
        $userId = $request->user()->id;
        $quote = Quote::where('user_id', $userId)->where('id', $id)->first();

        if (!$quote) {
            return response()->json([
                'success' => false,
                'message' => "Quotation #{$id} was not found."
            ], 404);
        }

        if (strtolower($quote->status) === 'rejected') {
            return response()->json([
                'success' => false,
                'message' => 'This quotation has already been rejected.'
            ], 409);
        }

        if (strtolower($quote->status) === 'accepted') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot reject a quotation that has already been accepted and booked.'
            ], 422);
        }

        $now = Carbon::now();
        $quote->status = 'Rejected';
        $quote->description = ($quote->description ?: '') . "\n[Declined by customer on " . $now->format('Y-m-d H:i:s') . "]";
        $quote->save();

        return response()->json([
            'success' => true,
            'message' => "Quotation #{$id} has been declined.",
            'data' => [
                'quote' => $quote,
                'rejected_at' => $now->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    public function pickups(Request $request)
    {
        $userId = $request->user()->id;
        $rawPickups = Shipment::where('user_id', $userId)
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
        return response()->json(['success' => true, 'data' => $rawPickups]);
    }

    public function orders(Request $request)
    {
        $userId = $request->user()->id;
        $rawOrders = \App\Models\Order::where('user_id', $userId)->get();
        $orders = $rawOrders->map(function ($o) {
            $num = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$o->value), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            return [
                'id' => $o->id,
                'date' => date('M d, Y', strtotime($o->date)),
                'mode' => 'Freight Delivery',
                'origin' => $o->client,
                'destination' => $o->email,
                'price' => '$' . number_format($num, 2),
                'status' => $o->status
            ];
        });
        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function billing(Request $request)
    {
        $userId = $request->user()->id;
        $invoices = \App\Models\Order::where('user_id', $userId)
            ->get()
            ->map(function ($o, $index) {
                $num = (double) filter_var(str_replace(['$', '$', 'USD', 'usd', ','], '', (string)$o->value), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                return [
                    'id' => 'INV-2026-00' . ($index + 80),
                    'order_id' => $o->id,
                    'date' => $o->date,
                    'due_date' => date('Y-m-d', strtotime($o->date . ' + 14 days')),
                    'amount' => '$' . number_format($num, 2),
                    'status' => $o->payment === 'Paid' ? 'Paid' : 'Pending'
                ];
            });
        return response()->json(['success' => true, 'data' => $invoices]);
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
        return response()->json([
            'success' => true,
            'data' => $cards
        ]);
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
        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }

    public function support()
    {
        $userId = Auth::id();
        $tickets = Ticket::where('user_id', $userId)->get()->map(function ($t) {
            return [
                'id' => $t->id,
                'title' => $t->title,
                'category' => $t->category,
                'priority' => $t->priority,
                'date' => $t->date,
                'status' => $t->status
            ];
        });
        return response()->json([
            'success' => true,
            'data' => $tickets
        ]);
    }

    public function contact()
    {
        $contact = [
            [
                'department' => 'General Support',
                'email' => 'support@scan2freight.com',
                'phone' => '+91 9811 000 000',
                'hours' => '24/7'
            ],
            [
                'department' => 'Billing Queries',
                'email' => 'billing@scan2freight.com',
                'phone' => '+91 9811 000 001',
                'hours' => 'Mon-Fri 9AM-5PM'
            ]
        ];
        return response()->json([
            'success' => true,
            'data' => $contact
        ]);
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|string',
            'text' => 'required|string',
        ]);

        $ticket = Ticket::create([
            'id' => 'TCK-' . rand(1000, 9999),
            'user_id' => $request->user()->id,
            'status' => 'Open',
            'priority' => $request->priority,
            'category' => $request->category,
            'title' => $request->title,
            'text' => $request->text,
            'user' => $request->user()->name,
            'date' => date('Y-m-d'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Support ticket created successfully.',
            'data' => $ticket
        ], 201);
    }

    /**
     * Get the authenticated customer's profile and summary stats.
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $totalShipments = Shipment::where('user_id', $user->id)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?: '',
                'company' => $user->company ?: '',
                'address' => $user->address ?: '',
                'city' => $user->city ?: '',
                'country' => $user->country ?: '',
                'device_id' => $user->device_id ?: '',
                'device_platform' => $user->device_platform ?: '',
                'role' => $user->role ?? 'customer',
                'account_type' => ($user->role === 'customer' || empty($user->role)) ? 'PREMIUM CLIENT' : strtoupper($user->role),
                'status' => $user->status ?? 'Active',
                'created_at' => $user->created_at ? $user->created_at->toISOString() : null,
                'registered_date' => $user->created_at ? $user->created_at->format('M d, Y') : date('M d, Y'),
                'total_shipments_booked' => $totalShipments,
                'avatar_url' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=2563eb&color=fff&size=128',
            ]
        ]);
    }

    /**
     * Update customer profile details.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);

        $updateData = [];
        if (!empty($validated['name'])) $updateData['name'] = $validated['name'];
        if (!empty($validated['email'])) $updateData['email'] = $validated['email'];
        if (array_key_exists('phone', $validated)) $updateData['phone'] = $validated['phone'];
        if (array_key_exists('company', $validated)) $updateData['company'] = $validated['company'];
        if (array_key_exists('address', $validated)) $updateData['address'] = $validated['address'];
        if (array_key_exists('city', $validated)) $updateData['city'] = $validated['city'];
        if (array_key_exists('country', $validated)) $updateData['country'] = $validated['country'];

        $user->update($updateData);

        $totalShipments = Shipment::where('user_id', $user->id)->count();

        return response()->json([
            'success' => true,
            'message' => 'Profile information updated successfully.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?: '',
                'company' => $user->company ?: '',
                'address' => $user->address ?: '',
                'city' => $user->city ?: '',
                'country' => $user->country ?: '',
                'device_id' => $user->device_id ?: '',
                'device_platform' => $user->device_platform ?: '',
                'role' => $user->role ?? 'customer',
                'account_type' => ($user->role === 'customer' || empty($user->role)) ? 'PREMIUM CLIENT' : strtoupper($user->role),
                'status' => $user->status ?? 'Active',
                'created_at' => $user->created_at ? $user->created_at->toISOString() : null,
                'registered_date' => $user->created_at ? $user->created_at->format('M d, Y') : date('M d, Y'),
                'total_shipments_booked' => $totalShipments,
                'avatar_url' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=2563eb&color=fff&size=128',
            ]
        ]);
    }

    /**
     * Update customer password with current password verification.
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Please enter your current account password.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'The new password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided current password does not match your account password.',
                'errors' => [
                    'current_password' => ['The provided current password does not match your account password.']
                ]
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password settings updated successfully.',
        ]);
    }

    /**
     * Delete user account and personal data (Google Play Policy Compliance).
     */
    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        // If user submitted password for re-authentication, verify it
        if ($request->filled('password')) {
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'The password you entered is incorrect.',
                    'errors' => [
                        'password' => ['The password you entered is incorrect.']
                    ]
                ], 422);
            }
        }

        // Check if there are active shipments currently in transit
        $activeShipmentsCount = Shipment::where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'LIKE', '%transit%')
                  ->orWhere('status', 'LIKE', '%active%')
                  ->orWhere('status', 'LIKE', '%dispatched%');
            })->count();

        if ($activeShipmentsCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "You currently have {$activeShipmentsCount} active shipment(s) in transit. For international maritime/air customs regulations and cargo liability, accounts with shipments in transit cannot be closed until delivery is completed. Please contact support at info@scan2freight.com.",
            ], 400);
        }

        // Revoke all API personal access tokens
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        // Anonymize personal identifying information (PII) to comply with Google Play User Data Deletion Policy
        // while preserving relational integrity for historical financial/customs audit logs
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

        return response()->json([
            'success' => true,
            'message' => 'Your account and personal information have been permanently removed.',
        ]);
    }
}
