<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('email')->unique(); // 👈 زدنا هاد السطر باش يتحل مشكل الـ email
            $table->string('type'); // pharmacy, medecin, ambulance, resto, cafe, market, taxi, livraison
            $table->string('city'); 
            $table->string('address'); 
            $table->string('phone'); 
            $table->string('latitude')->nullable(); 
            $table->string('longitude')->nullable();
            $table->string('activation_code')->nullable(); // 👈 زدنا هاد السطر حيت كاين ف الـ Controller
            $table->boolean('is_active')->default(false); 
            $table->boolean('is_24h')->default(false); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};