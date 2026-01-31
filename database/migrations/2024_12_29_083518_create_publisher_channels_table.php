<?php

use App\Models\User;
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
        Schema::create('publisher_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->unsignedBigInteger('manager_account_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('image')->nullable();
            $table->string('link');
            $table->enum('platform', [FACEBOOK, YOUTUBE]);
            $table->boolean('is_active')->default(1);

            $table->text('page_access_token')->nullable();
            $table->text('page_access_token_long')->nullable();
            $table->dateTime('token_expires_at')->nullable();
            $table->dateTime('token_updated_at')->nullable();

            $table->text('facebook_app_id')->nullable();
            $table->text('facebook_app_secret')->nullable();

            $table->unsignedBigInteger('creator_id')->nullable();
            $table->unsignedBigInteger('updater_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publisher_channels');
    }
};
