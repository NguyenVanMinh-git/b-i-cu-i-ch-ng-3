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
        $table->string('student_name')->nullable();
        $table->string('student_email')->nullable();
        $table->string('student_phone')->nullable();
        $table->unsignedBigInteger('user_id')->nullable()->change(); // Cho phép null nếu không chọn user có sẵn
    });
}
};
