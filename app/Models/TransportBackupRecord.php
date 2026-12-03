<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupRecord extends Model
{
    protected $table = 'b0485_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'opened_on', 'money_amount', 'source_name'];

    protected $casts = ['delivered' => 'boolean', 'opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
