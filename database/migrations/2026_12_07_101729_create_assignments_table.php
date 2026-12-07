<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('course_name');
            $table->string('title');
            $table->string('lecturer')->nullable();
            $table->text('description')->nullable();
            $table->dateTime('deadline');
            $table->string('priority')->default('sedang'); // rendah, sedang, tinggi
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->json('images')->nullable();
            $table->timestamp('completed_at')->nullable(); // kosong = belum selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};