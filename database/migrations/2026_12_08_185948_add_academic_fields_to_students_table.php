<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'student_class')) {
                $table->string('student_class')->nullable()->after('roll_no');
            }

            if (!Schema::hasColumn('students', 'section')) {
                $table->string('section')->nullable()->after('student_class');
            }

            if (!Schema::hasColumn('students', 'admission_year')) {
                $table->string('admission_year', 20)->nullable()->after('section');
            }

            if (!Schema::hasColumn('students', 'previous_admission_year')) {
                $table->string('previous_admission_year', 20)->nullable()->after('admission_year');
            }

            if (!Schema::hasColumn('students', 'previous_details')) {
                $table->string('previous_details')->nullable()->after('previous_admission_year');
            }

            if (!Schema::hasColumn('students', 'guardian_name')) {
                $table->string('guardian_name')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('students', 'guardian_phone')) {
                $table->string('guardian_phone', 20)->nullable()->after('guardian_name');
            }

            if (!Schema::hasColumn('students', 'academic_status')) {
                $table->string('academic_status')->default('Active')->after('previous_details');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $columns = [
                'student_class',
                'section',
                'admission_year',
                'previous_admission_year',
                'previous_details',
                'guardian_name',
                'guardian_phone',
                'academic_status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('students', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};