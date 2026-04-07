<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('enrollments', function (Blueprint $table) {
        // Thêm các cột còn thiếu
        if (!Schema::hasColumn('enrollments', 'student_name')) {
            $table->string('student_name')->after('id');
        }
        if (!Schema::hasColumn('enrollments', 'student_email')) {
            $table->string('student_email')->after('student_name');
        }
        if (!Schema::hasColumn('enrollments', 'student_phone')) {
            $table->string('student_phone')->after('student_email');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            //
        });
    }
};
