<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class JobJarPhase2AgentsMoneyPilots extends Migration
{
    public function up()
    {
        Schema::table('job_jar_projects', function (Blueprint $table) {
            $table->string('tenant_slug', 64)->nullable()->after('status');
            $table->index('tenant_slug');
        });

        Schema::table('job_jar_plans', function (Blueprint $table) {
            $table->string('money_tag', 32)->nullable()->after('money_hypothesis'); // friction|visitor|revenue|retention|ops
            $table->string('money_result', 32)->nullable()->after('money_tag'); // pending|win|lose|unknown
            $table->text('money_outcome')->nullable()->after('money_result');
        });

        Schema::create('job_jar_agent_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('plan_id');
            $table->string('cursor_agent_id', 80)->nullable();
            $table->string('cursor_run_id', 80)->nullable();
            $table->string('agent_url', 500)->nullable();
            $table->string('status', 48)->default('queued'); // queued|CREATING|RUNNING|FINISHED|ERROR|...
            $table->longText('prompt')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->foreign('plan_id')->references('id')->on('job_jar_plans')->onDelete('cascade');
            $table->index('plan_id');
            $table->index('cursor_agent_id');
        });

        Schema::create('job_jar_money_ledger', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('plan_id')->nullable();
            $table->uuid('project_id')->nullable();
            $table->string('tag', 32); // friction|visitor|revenue|retention|ops
            $table->string('result', 32)->default('pending'); // pending|win|lose|unknown
            $table->text('note')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->timestamps();

            $table->foreign('plan_id')->references('id')->on('job_jar_plans')->onDelete('set null');
            $table->foreign('project_id')->references('id')->on('job_jar_projects')->onDelete('set null');
            $table->index(['tag', 'result']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_jar_money_ledger');
        Schema::dropIfExists('job_jar_agent_runs');

        Schema::table('job_jar_plans', function (Blueprint $table) {
            $table->dropColumn(['money_tag', 'money_result', 'money_outcome']);
        });

        Schema::table('job_jar_projects', function (Blueprint $table) {
            $table->dropIndex(['tenant_slug']);
            $table->dropColumn('tenant_slug');
        });
    }
}
