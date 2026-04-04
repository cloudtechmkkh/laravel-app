<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrimaryCategory extends Model
{
    public function secondary()
    {
        return $this->hasMany(SecondaryCategory::class);
    }
}
