<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_details', function (Blueprint $table) {
            $table->id();
            $table->integer('cat_id')->unsigned();
            $table->integer('type_id')->unsigned();
            $table->string('course_name', 191)->nullable();
            $table->string('course_grade', 191)->nullable();
            $table->string('course_duration', 191)->nullable();
            $table->string('course_image', 191)->nullable();
            $table->string('course_video', 191)->nullable();
            $table->decimal('course_price', 10, 2)->default(00.00);
            $table->text('course_short_desc')->nullable();
            $table->text('course_long_desc')->nullable();
            $table->text('prerequisite')->nullable();

            $table->boolean('status')->default(0);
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
        Schema::dropIfExists('course_details');
    }
}
