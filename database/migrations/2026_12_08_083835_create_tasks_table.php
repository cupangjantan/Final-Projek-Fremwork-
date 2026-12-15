<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->unsignedBigInteger('course_id')->nullable();
        $table->string('title');
        $table->text('description')->nullable();
        $table->dateTime('deadline_at');
        $table->unsignedInteger('est_minutes')->nullable();
        $table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');
        $table->enum('status', ['belum', 'dikerjakan', 'selesai'])->default('belum');
        $table->dateTime('completed_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
