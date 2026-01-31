<?php

use App\Models\Campaign;
use App\Models\VideoContent;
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
        Schema::create('video_content_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Campaign::class);
            $table->foreignIdFor(VideoContent::class);

            $table->bigInteger('impressions')->default(0);
            $table->bigInteger('views')->default(0);
            $table->bigInteger('fifteen_seconds_views')->default(0);
            $table->bigInteger('unique_views')->default(0);
            $table->bigInteger('complete_views')->default(0);
            $table->bigInteger('likes')->default(0);
            $table->bigInteger('comments')->default(0);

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
        Schema::dropIfExists('video_content_logs');
    }
};
