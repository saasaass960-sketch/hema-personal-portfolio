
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

            $table->string('title_en');
            $table->string('title_ar');

            $table->string('slug')->unique();

            $table->text('short_description_en');
            $table->text('short_description_ar');

            $table->longText('description_en')->nullable();
            $table->longText('description_ar')->nullable();

            $table->string('featured_image')->nullable();

            $table->string('github_url')->nullable();
            $table->string('live_demo_url')->nullable();

            $table->string('project_type')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_visible')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

