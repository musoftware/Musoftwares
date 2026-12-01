<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** A push that goes out once a day per person (see GiftReminders). */
class AppPushLog extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'kind', 'day'];

    protected $casts = ['day' => 'date:Y-m-d'];
}
