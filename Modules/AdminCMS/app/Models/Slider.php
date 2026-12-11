<?php

namespace Modules\AdminCMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\AdminCMS\Database\Factories\SliderFactory;

class Slider extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): SliderFactory
    // {
    //     // return SliderFactory::new();
    // }
}
