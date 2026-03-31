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
        Schema::table('business_results', function (Blueprint $table) {
            $table->decimal('circulating_funds', 15, 2)->default(0)->after('profit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_results', function (Blueprint $table) {
            $table->dropColumn('circulating_funds');
        });
    }
};
