<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('nrb_estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->unique()->constrained('countries')->onDelete('cascade');
            $table->string('estimate_display')->nullable(); // e.g. "50k+"
            $table->boolean('is_highlighted')->default(false);
            $table->json('coordinates')->nullable(); // For map marker placement if needed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('nrb_estimates');
    }
};
