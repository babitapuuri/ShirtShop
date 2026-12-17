<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    #[Fillable(['user_id','cloth_id','size','price'])]
class Cart extends Model
{
    protected $table='cart'; 

    public function userdetail(){
        return $this->belongsTo(User::class); 
    }
    public function cloth(){
        return $this->belongsTo(Clothes::class); 
    }
}
