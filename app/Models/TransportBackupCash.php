<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupCash extends Model
{
    protected $table = 'b0485_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['due_on' => 'date'];
}
