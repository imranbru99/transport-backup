<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBackupCrew extends Model
{
    protected $table = 'b0485_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'active_crew', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
