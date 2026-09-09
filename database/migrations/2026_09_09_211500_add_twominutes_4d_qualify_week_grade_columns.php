<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTwominutes4dQualifyWeekGradeColumns extends Migration
{
    public function up()
    {
        Schema::table('twominutes_4d_records', function (Blueprint $table) {
            if (! Schema::hasColumn('twominutes_4d_records', 'sport_week')) {
                $table->integer('sport_week')->nullable()->after('game_date')->index();
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'streak_wins')) {
                $table->unsignedSmallInteger('streak_wins')->nullable()->after('streak');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'streak_losses')) {
                $table->unsignedSmallInteger('streak_losses')->nullable()->after('streak_wins');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'qualify_bucket')) {
                $table->string('qualify_bucket', 16)->nullable()->after('streak_losses')->index();
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'is_national_tv')) {
                $table->boolean('is_national_tv')->default(false)->after('qualify_bucket')->index();
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'is_top24')) {
                $table->boolean('is_top24')->default(false)->after('is_national_tv')->index();
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'pre_grade_streak')) {
                $table->string('pre_grade_streak', 120)->nullable()->after('is_top24');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'su_grade')) {
                $table->string('su_grade', 16)->nullable()->after('pre_grade_streak');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'ats_grade')) {
                $table->string('ats_grade', 16)->nullable()->after('su_grade');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'ou_grade')) {
                $table->string('ou_grade', 16)->nullable()->after('ats_grade');
            }
            if (! Schema::hasColumn('twominutes_4d_records', 'graded_at')) {
                $table->timestamp('graded_at')->nullable()->after('ou_grade');
            }

            $table->index(['sport', 'source_filename'], 't4d_sport_filename_idx');
            $table->index(['sport', 'sport_week'], 't4d_sport_week_idx');
        });
    }

    public function down()
    {
        Schema::table('twominutes_4d_records', function (Blueprint $table) {
            $table->dropIndex('t4d_sport_filename_idx');
            $table->dropIndex('t4d_sport_week_idx');

            foreach ([
                'sport_week', 'streak_wins', 'streak_losses', 'qualify_bucket',
                'is_national_tv', 'is_top24', 'pre_grade_streak',
                'su_grade', 'ats_grade', 'ou_grade', 'graded_at',
            ] as $col) {
                if (Schema::hasColumn('twominutes_4d_records', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
