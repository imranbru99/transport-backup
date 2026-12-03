<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupSupply extends Model
{
    protected $table = 'b0485_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
