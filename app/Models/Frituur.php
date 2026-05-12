<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frituur extends Model
{
    public function snackBoxes()
    {
        return $this->hasMany(SnackBox::class);
    }
}
