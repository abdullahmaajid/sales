<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('car_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('tenor')->unsigned()->nullable();
            $table->unsignedBigInteger('dp_amount')->nullable();
            $table->boolean('request_home_visit')->default(false);
            $table->text('message')->nullable();
            $table->enum('status', ['new', 'contacted', 'closed_won', 'closed_lost'])->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
