<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentAuthLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists("payment_auth_logs");
        Schema::create('payment_auth_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['success', 'failed']);
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->timestamp('attempted_at');

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_auth_logs');
    }
}
