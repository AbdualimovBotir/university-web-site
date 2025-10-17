<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('admin_event_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_event_id')->constrained('admin_events')->cascadeOnDelete();
            $table->string('path');             // storage path: e.g. news/img.jpg
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('admin_event_images');
    }
};
