<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupParty extends Model
{
    protected $table = 'b0485_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'due_on', 'handler_name', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date'];
}
