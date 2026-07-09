<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained('campuses')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('code', 30);
            $table->boolean('status')->default(true);
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['campus_id', 'code']);
            $table->index('campus_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
