<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'owner_id',
        'filename',
        'title'
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
