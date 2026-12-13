<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'teacher_code',
        'phone',
        'qualification',
        'academic_year',
        'subjects',
        'assigned_classes',
        'joining_date',
        'status',
    ];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'teacher_code')) {
                $table->string('teacher_code')->nullable()->unique()->after('role');
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('teacher_code');
            }

            if (!Schema::hasColumn('users', 'qualification')) {
                $table->string('qualification')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('users', 'academic_year')) {
                $table->string('academic_year')->nullable()->after('qualification');
            }

            if (!Schema::hasColumn('users', 'subjects')) {
                $table->text('subjects')->nullable()->after('academic_year');
            }

            if (!Schema::hasColumn('users', 'assigned_classes')) {
                $table->text('assigned_classes')->nullable()->after('subjects');
            }

            if (!Schema::hasColumn('users', 'joining_date')) {
                $table->date('joining_date')->nullable()->after('assigned_classes');
            }

            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('Active')->after('joining_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ($this->columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
