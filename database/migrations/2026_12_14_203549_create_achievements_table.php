
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();

            $table->string('title_en');
            $table->string('title_ar');

            $table->string('organization_en')->nullable();
            $table->string('organization_ar')->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            $table->string('certificate_image')->nullable();
            $table->string('certificate_url')->nullable();

            $table->date('issue_date')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_visible')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
