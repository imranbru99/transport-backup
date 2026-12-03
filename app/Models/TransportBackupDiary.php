<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupDiary extends Model
{
    protected $table = 'b0485_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'severity', 'witness_name', 'attachment_ref'];

    protected $casts = ['happened_on' => 'date'];
}
