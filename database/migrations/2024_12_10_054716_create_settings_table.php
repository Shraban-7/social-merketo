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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name');
            $table->string('logo');
            $table->string('app_version');
            $table->boolean('maintenance_mode')->default(0);
            $table->string('maintenance_text')->nullable();
            
            $table->string('youtube_api_key')->nullable();
            // $table->text('facebook_app_id')->nullable();
            // $table->text('facebook_app_secret')->nullable();
            
            $table->unsignedBigInteger('updater_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
