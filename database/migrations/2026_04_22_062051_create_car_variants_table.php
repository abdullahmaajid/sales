<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('price');
            $table->enum('transmission', ['MT', 'AT', 'CVT', 'EV'])->default('MT');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_variants');
    }
};
