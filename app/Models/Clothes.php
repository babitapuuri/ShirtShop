<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clothes extends Model
{
    protected $table = "clothes";

    protected $fillable = [
        "name",
        "category_id",
        "description",
        "image",
        "sizes",
        "color",
        "price"
    ];
    public function category(){
        return $this->belongsTo(Categories::class,'category_id');
    }
}
