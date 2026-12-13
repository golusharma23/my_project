<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'lecture_no')) {
                $table->unsignedTinyInteger('lecture_no')->default(1)->after('attendance_date')->index();
            }
            if (!Schema::hasColumn('attendances', 'lecture_slot')) {
                $table->string('lecture_slot', 60)->nullable()->after('lecture_no');
            }
        });

        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropUnique('attendances_student_date_unique');
            });
        } catch (\Throwable $e) {
        }

        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unique(['student_id', 'attendance_date', 'lecture_no'], 'attendances_student_date_lecture_unique');
            });
        } catch (\Throwable $e) {
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            try {
                $table->dropUnique('attendances_student_date_lecture_unique');
            } catch (\Throwable $e) {
            }
            $table->unique(['student_id', 'attendance_date'], 'attendances_student_date_unique');
            if (Schema::hasColumn('attendances', 'lecture_slot')) {
                $table->dropColumn('lecture_slot');
            }
            if (Schema::hasColumn('attendances', 'lecture_no')) {
                $table->dropColumn('lecture_no');
            }
        });
    }
};