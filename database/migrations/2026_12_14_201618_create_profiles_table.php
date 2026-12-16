
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // Personal Information
            $table->string('name_en');
            $table->string('name_ar');

            // Job Title
            $table->string('job_title_en');
            $table->string('job_title_ar');

            // Short Description
            $table->text('tagline_en');
            $table->text('tagline_ar');

            // About
            $table->longText('about_en');
            $table->longText('about_ar');

            // Files
            $table->string('profile_image')->nullable();
            $table->string('cv_en')->nullable();
            $table->string('cv_ar')->nullable();

            // Location
            $table->string('location_en')->nullable();
            $table->string('location_ar')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
