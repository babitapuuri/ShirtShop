<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = "orderitem"; 
    protected $fillable = ['user_id','order_id','cloth_id','size','price']; 
    public function users(){
        return $this->belongsTo(User::class,'user_id'); 
    }
    public function cloth(){
        return $this->belongsTo(Clothes::class,'cloth_id'); 
    }
    public function order(){
        return $this->belongsTo(Orders::class,'order_id');
    }
}
