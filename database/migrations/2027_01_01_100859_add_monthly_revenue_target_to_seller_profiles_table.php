<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->decimal('monthly_revenue_target', 12, 2)
                ->default(10000)
                ->after('approval_status');
        });
    }
    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropColumn('monthly_revenue_target');
        });
    }
};
