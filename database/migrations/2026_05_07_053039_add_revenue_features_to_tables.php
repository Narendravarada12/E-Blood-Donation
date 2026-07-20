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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false)->after('blood_group');
            $table->timestamp('premium_until')->nullable()->after('is_premium');
        });

        Schema::table('blood_requests', function (Blueprint $table) {
            $table->boolean('is_boosted')->default(false)->after('status');
            $table->timestamp('boosted_until')->nullable()->after('is_boosted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
