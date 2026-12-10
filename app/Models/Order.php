<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grand_total',
        'sub_total',
        'discount',
        'delivery_charges',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip',
        'status',
        'payment_method',
        'payment_status',
    ];

    // Order belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}