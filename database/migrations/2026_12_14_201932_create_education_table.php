
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();

            $table->string('institution_en');
            $table->string('institution_ar');

            $table->string('degree_en');
            $table->string('degree_ar');

            $table->string('field_en');
            $table->string('field_ar');

            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            $table->string('grade')->nullable();

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->boolean('is_current')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
