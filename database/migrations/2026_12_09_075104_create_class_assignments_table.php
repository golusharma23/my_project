<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('class_assignments')) {
            return;
        }

        Schema::create('class_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('teacher_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('handover_from_assignment_id')
                ->nullable()
                ->constrained('class_assignments')
                ->nullOnDelete();

            $table->foreignId('handed_over_to_teacher_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('institution_type', 20)->default('school');
            $table->string('class_name', 100);
            $table->string('section', 30)->nullable();
            $table->string('subject', 150);

            $table->date('class_date');
            $table->string('time_slot', 80);
            $table->enum('status', ['scheduled', 'completed', 'handed_over'])
                ->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('handed_over_at')->nullable();

            $table->timestamps();

            $table->index(['teacher_id', 'class_date', 'status']);
            $table->index(
                ['institution_type', 'class_name', 'section', 'class_date'],
                'ca_inst_cls_sec_date_idx'
            );
            $table->index('handed_over_to_teacher_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assignments');
    }
};