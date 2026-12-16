
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            $table->string('person_name');
            $table->string('person_position')->nullable();
            $table->string('company_name')->nullable();

            $table->text('content_en');
            $table->text('content_ar')->nullable();

            $table->string('person_image')->nullable();

            $table->unsignedTinyInteger('rating')->nullable();

            $table->boolean('is_visible')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
