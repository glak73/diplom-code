<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_groups', function (Blueprint $table) {
            $table->id(); // Уникальный идентификатор группы
            $table->unsignedTinyInteger('course_number'); // Номер курса (например, 1-5)
            $table->string('group_name'); // Название группы
            $table->boolean('after_9th_grade')->default(true);
            $table->boolean('is_budgetary')->default(true); // Булево значение: пришел ли студент после 9 класса
            $table->json('subjects')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_groups');
    }
}
