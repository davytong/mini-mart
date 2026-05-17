<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{

// app/Models/Supplier.php
protected $fillable = [
    'name',
    'phone',
    'email',
    'company',
    'address',
    'note',
];

    public function purchases()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
