<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Contact extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name','primary_email','primary_phone','gender',
        'profile_image','additional_file','is_active','merged_to'
    ];

    public function emails()
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function phones()
    {
        return $this->hasMany(ContactPhone::class);
    }

    public function customFields()
    {
        return $this->hasMany(ContactCustomField::class);
    }
}
