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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('locator', 10)->unique();

            // Referències: queden a NULL si s'esborra el client, el torn o la taula
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dining_table_id')->nullable()->constrained()->nullOnDelete();

            // L'interval real que ocupa la taula
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedTinyInteger('guests');

            // Còpia per a l'històric
            $table->string('table_name', 20);
            $table->unsignedTinyInteger('table_min_capacity');
            $table->unsignedTinyInteger('table_max_capacity');
            $table->string('shift_name', 50)->nullable();

            // Dades de contacte (obligatòries sempre)
            $table->string('name');
            $table->string('surname');
            $table->string('email');
            $table->string('phone', 20);

            $table->string('status', 20)->default('confirmed'); // confirmed | cancelled | no_show
            $table->string('source', 20)->default('web');       // web | platform
            $table->timestamps();

            $table->index(['dining_table_id', 'starts_at', 'ends_at']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
