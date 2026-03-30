<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();
        $table->string('student_id');
        $table->string('subject_name');
        $table->string('subject_no');
        $table->string('room_no')->nullable();
        $table->string('teacher_name');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('schedules_tabl');
    }
};
