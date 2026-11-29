<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppCheckin extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'day', 'streak'];

    protected $casts = ['streak' => 'integer'];
}
