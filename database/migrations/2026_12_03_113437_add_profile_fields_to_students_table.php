<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'roll_no')) {
                $table->string('roll_no')->nullable()->after('name');
            }
            if (!Schema::hasColumn('students', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('students', 'gender')) {
                $table->string('gender')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('students', 'course')) {
                $table->string('course')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('students', 'address')) {
                $table->text('address')->nullable()->after('course');
            }
            if (!Schema::hasColumn('students', 'profile_image')) {
                $table->string('profile_image')->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        $columns = [
            'roll_no',
            'phone',
            'gender',
            'course',
            'address',
            'profile_image',
        ];

        Schema::table('students', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn('students', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};