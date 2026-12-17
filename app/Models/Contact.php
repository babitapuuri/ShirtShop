<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['username','email','subject','message'])]

class Contact extends Model
{
    protected $table="contact"; 
}
