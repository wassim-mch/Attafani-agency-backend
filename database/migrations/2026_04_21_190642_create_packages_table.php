<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            // 🧳 Infos principales
            $table->string('title');
            $table->text('description')->nullable();

            // 🌍 Destination + durée
            $table->string('destination')->nullable();
            $table->integer('duration')->nullable(); // en jours

            // 🧩 Relations
            $table->boolean('has_flight')->default(false);
            $table->foreignId('hotel_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('has_transport')->default(false);

            // 💰 Prix
            $table->decimal('price', 10, 2);

            // 📅 Dates
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // 🔥 Status
            $table->enum('status', ['actif', 'complet', 'inactif'])->default('actif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};