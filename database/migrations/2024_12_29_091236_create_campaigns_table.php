<?php

use App\Models\Campaign;
use App\Models\Package;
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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id');

            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Package::class);
            $table->string('package_name');
            $table->integer('budget')->nullable();

            $table->string('cpv_type')->nullable(); //views or fifteen_seconds_views
            $table->double('cpv')->default(0);
            $table->bigInteger('price')->nullable();

            $table->date('start_date');
            $table->string('duration')->nullable();
            $table->bigInteger('target_views')->nullable();
            $table->date('end_date')->nullable();

            $table->dateTime('expires_at');
            $table->tinyInteger('status')->default(Campaign::PENDING);

            $table->string('name');

            $table->bigInteger('fb_impressions')->default(0);
            $table->bigInteger('fb_views')->default(0);
            $table->bigInteger('fb_fifteen_seconds_views')->default(0);
            $table->bigInteger('fb_unique_views')->default(0);
            $table->bigInteger('fb_complete_views')->default(0);
            $table->bigInteger('fb_likes')->default(0);
            $table->bigInteger('fb_comments')->default(0);

            $table->integer('fb_male_audience')->default(0)->comment('%');
            $table->integer('fb_female_audience')->default(0)->comment('%');
            $table->integer('fb_hook_rate')->default(0)->comment('%');
            $table->integer('fb_hold_rate')->default(0)->comment('%');
            $table->integer('fb_vcr')->default(0)->comment('%');

            $table->bigInteger('yt_impressions')->default(0);
            $table->bigInteger('yt_views')->default(0);
            $table->bigInteger('yt_likes')->default(0);
            $table->bigInteger('yt_comments')->default(0);
            $table->bigInteger('yt_fifteen_seconds_views')->default(0);
            $table->bigInteger('yt_unique_views')->default(0);
            $table->bigInteger('yt_complete_views')->default(0);

            $table->double('cpm')->default(0);
            $table->double('vcr')->default(0);
            $table->double('hook_rate')->default(0);
            $table->double('hold_rate')->default(0);

            $table->integer('total_publishers')->default(0);
            $table->integer('total_contents')->default(0);

            $table->text('category_ids')->nullable();
            $table->text('publisher_ids')->nullable();
            $table->text('negative_keywords')->nullable();
            $table->text('description')->nullable();

            $table->unsignedBigInteger('approved_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
