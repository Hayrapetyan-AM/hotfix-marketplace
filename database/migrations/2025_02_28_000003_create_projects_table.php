<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('description');
            $table->json('key_features')->nullable(); // ["Feature 1", "Feature 2"]
            $table->json('tech_stack')->nullable();   // ["Laravel", "Vue"]
            $table->string('preview_url')->nullable();
            $table->string('demo_video_url')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('download_path')->nullable(); // path to zip or folder in storage
            $table->string('version')->default('1.0');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sales_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_featured']);
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
