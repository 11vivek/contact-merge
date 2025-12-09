<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MergeLog extends Model
{
    protected $fillable = ['master_contact_id','secondary_contact_id','performed_by','snapshot'];

    protected $casts = [
        'snapshot' => 'array',
    ];
}
