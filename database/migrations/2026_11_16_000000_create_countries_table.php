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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->index();
            $table->string('official_name', 150)->nullable();
            $table->char('iso_2', 2)->unique();
            $table->char('iso_3', 3)->unique();
            $table->char('numeric_code', 3)->nullable();
            $table->string('calling_code', 15)->nullable();
            $table->string('region', 50)->nullable()->index();
            $table->string('flag', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
