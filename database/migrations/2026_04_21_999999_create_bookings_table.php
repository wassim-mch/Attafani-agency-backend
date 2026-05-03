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

    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->foreignId('flight_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('hotel_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('bus_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();

    $table->integer('seats')->default(1);

    $table->date('start_date')->nullable();
    $table->date('end_date')->nullable();

    $table->decimal('total_price', 10, 2)->default(0);

    $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');

    $table->timestamps();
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
