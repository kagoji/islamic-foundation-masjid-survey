<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidProfile extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_profiles';
    protected $guarded = [];
}
