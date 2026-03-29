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
        // 1. Tags for segmentation
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('color')->default('#4f46e5');
            $table->timestamps();
        });

        Schema::create('subscriber_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // 2. Enhance Newsletters
        Schema::table('newsletters', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable();
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->boolean('is_public')->default(false)->index();
            $table->integer('open_count')->default(0);
            $table->integer('click_count')->default(0);
        });

        // 3. Tracking details (opens/clicks per user)
        Schema::create('newsletter_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $table->timestamp('first_opened_at')->nullable();
            $table->timestamp('last_opened_at')->nullable();
            $table->integer('open_count')->default(0);
            $table->integer('click_count')->default(0);
            $table->timestamps();

            $table->unique(['newsletter_id', 'subscriber_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_tracking');
        Schema::table('newsletters', function (Blueprint $table) {
            $table->dropColumn(['scheduled_at', 'is_public', 'slug', 'open_count', 'click_count']);
        });
        Schema::dropIfExists('subscriber_tag');
        Schema::dropIfExists('tags');
    }
};
