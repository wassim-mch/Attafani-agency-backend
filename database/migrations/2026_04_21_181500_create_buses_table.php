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
    Schema::create('buses', function (Blueprint $table) {
    $table->id();
    $table->string('company');
    $table->string('departure_city');
    $table->string('arrival_city');
    $table->dateTime('departure_time');

    $table->text('description')->nullable(); // ⭐ TOURISME

    $table->decimal('price', 10, 2);
    $table->integer('available_seats');

    $table->string('status')->default('actif');

    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
