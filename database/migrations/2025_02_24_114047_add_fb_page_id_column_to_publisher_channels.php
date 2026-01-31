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
            $table->string('facebook_page_id')->nullable()->after('facebook_app_secret');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publisher_channels', function (Blueprint $table) {
            $table->dropColumn('facebook_page_id');
        });
    }
};
