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
        Schema::table('quotes', function (Blueprint $table) {
            if (!Schema::hasColumn('quotes', 'accepted_freight')) {
                $table->string('accepted_freight')->nullable()->after('cargo_value');
            }
            if (!Schema::hasColumn('quotes', 'ideal_freight')) {
                $table->string('ideal_freight')->nullable()->after('accepted_freight');
            }
            if (!Schema::hasColumn('quotes', 'attachment')) {
                $table->string('attachment', 500)->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn(['accepted_freight', 'ideal_freight', 'attachment']);
        });
    }
};
