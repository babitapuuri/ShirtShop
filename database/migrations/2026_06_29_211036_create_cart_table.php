<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id"); 
            $table->unsignedBigInteger("cloth_id"); 
            $table->double('price'); 
            $table->string('size'); 
            $table->foreign("user_id")->references("id")->on("users")->onDelete("cascade"); 
            $table->foreign("cloth_id")->references("id")->on("clothes")->onDelete("cascade"); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
