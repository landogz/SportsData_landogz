<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobJarTables extends Migration
{
    public function up()
    {
        Schema::create('job_jar_projects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('summary')->nullable();
            $table->text('money_hypothesis')->nullable();
            $table->string('status', 32)->default('active'); // active|archived
            $table->timestamps();
        });

        Schema::create('job_jar_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('project_id');
            $table->string('title', 255);
            $table->text('definition')->nullable();
            $table->text('goals')->nullable();
            $table->string('lane', 32)->default('wish_list'); // daily|active|wish_list
            $table->unsignedTinyInteger('priority')->default(3); // 1-5
            $table->date('target_date')->nullable();
            $table->string('owner', 32)->default('magic'); // coach|magic
            $table->text('napkin_text')->nullable();
            $table->text('money_hypothesis')->nullable();
            $table->string('status', 32)->default('open'); // open|done|archived
            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('job_jar_projects')->onDelete('cascade');
            $table->index(['lane', 'priority']);
            $table->index('project_id');
        });

        Schema::create('job_jar_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('project_id')->nullable();
            $table->uuid('plan_id')->nullable();
            $table->text('napkin_text');
            $table->json('claude_definition')->nullable();
            $table->string('status', 32)->default('draft'); // draft|defined|accepted
            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('job_jar_projects')->onDelete('set null');
            $table->foreign('plan_id')->references('id')->on('job_jar_plans')->onDelete('set null');
        });

        Schema::create('job_jar_chat_threads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('project_id')->nullable();
            $table->string('title', 200)->nullable();
            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('job_jar_projects')->onDelete('cascade');
        });

        Schema::create('job_jar_chat_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('thread_id');
            $table->string('role', 32); // user|assistant|system
            $table->longText('body');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->foreign('thread_id')->references('id')->on('job_jar_chat_threads')->onDelete('cascade');
            $table->index('thread_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_jar_chat_messages');
        Schema::dropIfExists('job_jar_chat_threads');
        Schema::dropIfExists('job_jar_tickets');
        Schema::dropIfExists('job_jar_plans');
        Schema::dropIfExists('job_jar_projects');
    }
}
