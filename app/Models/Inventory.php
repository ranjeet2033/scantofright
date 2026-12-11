<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    protected $guarded = [];
    public $incrementing = false;
    protected $primaryKey = 'sku';
    protected $keyType = 'string';
}
