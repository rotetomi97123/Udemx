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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('car_id')->constrained(); // cars.id

            $table->date('start_date');
            $table->date('end_date');

            $table->string('name');
            $table->string('email');
            $table->string('address');
            $table->string('phone');

            $table->unsignedInteger('days');
            $table->unsignedInteger('total_price');

            $table->timestamps();

            $table->index(['car_id', 'start_date', 'end_date']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
