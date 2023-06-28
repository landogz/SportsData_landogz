<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSdApiDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sd_api_details', function (Blueprint $table) {
            $table->id();
            $table->string('client_name')->nullable();
            $table->string('client_secret')->nullable();
            $table->string('client_id')->nullable();
            $table->string('access_token', 5000)->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('refresh_token', 5000)->nullable();
            $table->string('token_type')->nullable();
            $table->string('hostname')->nullable();
            $table->string('grant_type')->nullable();
            $table->datetime('token_expires_in')->nullable();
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
        Schema::dropIfExists('sd_api_details');
    }
}
