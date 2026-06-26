<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable=[
      'name','email','password','gender','phone','img','city'
    ];

    protected $hidden=[
        'password'
    ];

    public function casts()
    {
        return [
            'password' => 'hashed'
        ];
    }
}
