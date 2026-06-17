<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'price', 'estimate', 'description'])]
class Package extends Model
{
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
