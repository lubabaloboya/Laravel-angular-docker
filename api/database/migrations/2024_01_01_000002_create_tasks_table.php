<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTasksTable extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('workflow_id');
            $table->string('name');
            $table->text('description');
            $table->enum('status', ['pending', 'in-progress', 'completed', 'blocked'])->default('pending');
            $table->date('due_date')->nullable();
            $table->string('assignee')->nullable();
            $table->timestamps();
            
            $table->foreign('workflow_id')->references('id')->on('workflows')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::drop('tasks');
    }
}
