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
        Schema::create('test_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // CFIT, Kraepelin, Wartegg, Pohon, Orang
            $table->string('slug'); // cfit, kraepelin, wartegg, pohon, orang
            $table->enum('type', ['multiple_choice', 'arithmetic', 'drawing']); // Tipe input
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_types');
    }
};
