<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_stencils', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('steps')->nullable();
            $table->unsignedInteger('typical_days')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_stencils');
    }
};
