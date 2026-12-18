<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_district_id')->constrained('sub_districts')->cascadeOnDelete();
            $table->string('name');
            // Government (LGD) village code. Names can repeat inside a tehsil, so the code is the unique key.
            $table->string('village_code', 20)->nullable()->unique();
            $table->string('pincode', 10)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['sub_district_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
