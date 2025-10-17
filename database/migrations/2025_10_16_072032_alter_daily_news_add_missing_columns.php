<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Eslatma: Schema::hasColumn chaqiriqlari closure tashqarisida bo‘lishi kerak
        if (!Schema::hasColumn('daily_news', 'title') ||
            !Schema::hasColumn('daily_news', 'content') ||
            !Schema::hasColumn('daily_news', 'icon') ||
            !Schema::hasColumn('daily_news', 'tags') ||
            !Schema::hasColumn('daily_news', 'image_path') ||
            !Schema::hasColumn('daily_news', 'published_at')) {

            Schema::table('daily_news', function (Blueprint $table) {
                if (!Schema::hasColumn('daily_news', 'title')) {
                    $table->string('title')->after('id');
                }
                if (!Schema::hasColumn('daily_news', 'content')) {
                    $table->text('content')->nullable()->after('title');
                }
                if (!Schema::hasColumn('daily_news', 'icon')) {
                    $table->string('icon')->nullable()->after('content');
                }
                if (!Schema::hasColumn('daily_news', 'tags')) {
                    $table->string('tags')->nullable()->after('icon');
                }
                if (!Schema::hasColumn('daily_news', 'image_path')) {
                    $table->string('image_path')->nullable()->after('tags');
                }
                if (!Schema::hasColumn('daily_news', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->after('image_path');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('daily_news', function (Blueprint $table) {
            if (Schema::hasColumn('daily_news', 'published_at')) {
                $table->dropColumn('published_at');
            }
            if (Schema::hasColumn('daily_news', 'image_path')) {
                $table->dropColumn('image_path');
            }
            if (Schema::hasColumn('daily_news', 'tags')) {
                $table->dropColumn('tags');
            }
            if (Schema::hasColumn('daily_news', 'icon')) {
                $table->dropColumn('icon');
            }
            if (Schema::hasColumn('daily_news', 'content')) {
                $table->dropColumn('content');
            }
            if (Schema::hasColumn('daily_news', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
