<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('attendance_date')->index();
            $table->string('student_class', 60)->index();
            $table->string('section', 30)->nullable()->index();
            $table->enum('status', ['present', 'absent', 'leave', 'holiday'])->default('present')->index();
            $table->string('remarks', 255)->nullable();
            $table->unsignedBigInteger('marked_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'attendance_date'], 'attendances_student_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};