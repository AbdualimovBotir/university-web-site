<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_events', function (Blueprint $table) {
            // Agar fieldlar yo'q bo'lsa qo'shing
            if (!Schema::hasColumn('admin_events', 'image_path')) {
                $table->string('image_path')->nullable()->after('description');
            }
            if (!Schema::hasColumn('admin_events', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('image_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admin_events', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'is_published']);
        });
    }
};
?>