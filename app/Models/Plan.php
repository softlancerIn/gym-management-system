<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'duration_months', 'price', 'description'])]
class Plan extends Model
{
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
