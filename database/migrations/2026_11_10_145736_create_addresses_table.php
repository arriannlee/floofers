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
    Schema::create('addresses', function (Blueprint $table) {

        // Primary Key
        $table->id();

        // Foreign Key
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        // Address Details
        $table->string('address_line_1');
        $table->string('address_line_2')->nullable();
        $table->string('town_city');
        $table->string('county')->nullable();
        $table->string('postcode', 20);
        $table->string('country', 100);
        $table->string('phone', 30)->nullable();

        // Timestamps
        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
