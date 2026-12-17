<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table="orders"; 
    protected $fillable = ['user_id','transaction_id','location','status','transaction_type'];
    public function users(){
        return $this->belongsTo(User::class); 
    }
    public function orderitems(){
        return $this->belongsTo(OrderItem::class);
    }
}
