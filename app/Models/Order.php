<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'invoice_number', 'total_amount', 'status', 'shipping_address', 'phone']; 
    
    public function user()
    {
        return $this->belongsTo(User::class); 
    } 
    
    public function items() 
    { 
        return $this->hasMany(OrderItem::class); 
    } 
    
    public function payment() 
    { 
        return $this->hasOne(Payment::class); 
    } 
}
