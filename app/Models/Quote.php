<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'origin',
        'destination',
        'freight_type',
        'cargo_value',
        'accepted_freight',
        'ideal_freight',
        'weight',
        'dimensions',
        'description',
        'attachment',
        'price',
        'charge_breakdown',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'charge_breakdown' => 'array',
    ];

    public const CHARGE_FIELDS = [
        'pickup_charges' => '1. Pick up charges',
        'custom_clearance_charges' => '2. Custom clearance charges',
        'freight_charges' => '3. Freight charges',
        'origin_port_charges' => '4. Origin port charges',
        'destination_port_charges' => '5. Destination port charges inclusive of CFS',
        'destination_custom_clearance_charges' => '6. Custom clearance charges at destination',
        'taxes_and_duties' => '7. Taxes and duties',
        'delivery_charges' => '8. Delivery charges',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getContactNameParsedAttribute()
    {
        if (preg_match('/Contact\s*Name:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        if (preg_match('/Contact:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            // strip out Company or Phone if they were on the same line
            $val = trim($matches[1]);
            if (strpos($val, ' |') !== false) {
                $val = explode(' |', $val)[0];
            }
            return trim($val);
        }
        return 'Walk-in Client';
    }

    public function getContactEmailParsedAttribute()
    {
        if (preg_match('/Contact\s*Email:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        if (preg_match('/Email:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            $val = trim($matches[1]);
            if (strpos($val, ' |') !== false) {
                $val = explode(' |', $val)[0];
            }
            return trim($val);
        }
        return 'N/A';
    }

    public function getContactPhoneParsedAttribute()
    {
        if (preg_match('/Contact\s*Phone:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        if (preg_match('/Phone:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            $val = trim($matches[1]);
            if (strpos($val, ' |') !== false) {
                $val = explode(' |', $val)[0];
            }
            return trim($val);
        }
        return '';
    }

    public function getContactCompanyParsedAttribute()
    {
        if (preg_match('/Contact\s*Company:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        if (preg_match('/Company:\s*([^|\n\r]+)/i', $this->description, $matches)) {
            $val = trim($matches[1]);
            if (strpos($val, ' |') !== false) {
                $val = explode(' |', $val)[0];
            }
            return trim($val);
        }
        return '';
    }

    public function getCommodityParsedAttribute()
    {
        if (preg_match('/Commodity:\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return 'General Cargo';
    }

    public function getIncotermsParsedAttribute()
    {
        if (preg_match('/Incoterms:\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return 'N/A';
    }

    public function getContainerParsedAttribute()
    {
        if (preg_match('/(?:Container \/ Package|Container):\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    public function getLoadTypeParsedAttribute()
    {
        if (preg_match('/Load\s*Type:\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    public function getRoutingTypesParsedAttribute()
    {
        if (preg_match('/(?:Routing Types|Routing):\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    public function getInsuranceParsedAttribute()
    {
        if (preg_match('/(?:Insurance|Marine & Transit Insurance):\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return 'Not Requested';
    }

    public function getOogParsedAttribute()
    {
        if (preg_match('/(?:Out of Gauge \(OOG\) \/ Heavy Lift|OOG Cargo):\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return 'No';
    }

    public function getHandlingNotesParsedAttribute()
    {
        if (preg_match('/(?:Handling Notes|Notes):\s*([^\n\r]+)/i', $this->description, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }
}
