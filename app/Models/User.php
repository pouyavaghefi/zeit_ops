<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $guarded = [];

    public function fullName()
    {
        return $this->name .'&nbsp;'.$this->lname;
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }
}
