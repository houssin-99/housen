<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SnackBox extends Model
{
    protected $fillable = ['frituur_id', 'name', 'price', 'is_reserved'];

    public function frituur()
    {
        return $this->belongsTo(Frituur::class);
    }
}
