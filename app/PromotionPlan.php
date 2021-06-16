<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromotionPlan extends Model
{
    //
    use SoftDeletes;

    protected $table = 'promotion_plans';

    protected $fillable = [
        'title',
        'days',
        'price'
    ];
}
