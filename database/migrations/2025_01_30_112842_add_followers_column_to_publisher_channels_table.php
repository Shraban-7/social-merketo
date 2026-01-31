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
        Schema::table('publisher_channels', function (Blueprint $table) {
            $table->bigInteger('followers_count')->default(0)->after('link');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('followers_count')->default(0)->after('unread_notification_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publisher_channels', function (Blueprint $table) {
            $table->dropColumn('followers_count');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('followers_count');
        });
    }
};
