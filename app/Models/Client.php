<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'client_name',
        'email',
        'phone_no',
        'whatsapp',
        'gender',
        'designation',
        'city',
        'country',
        'timezone',
        'industry',
        'status',
    ];
}
