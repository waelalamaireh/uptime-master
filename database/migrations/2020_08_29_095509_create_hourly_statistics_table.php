<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHourlyStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hourly_statistics', function (Blueprint $table) {
            $table->id();
            $table->decimal('response_time');
            $table->integer('total_up');
            $table->integer('total_down');
            $table->decimal('percentage');
            $table->foreignId('website_id')->nullable()->constrained();
            $table->foreignId('daily_statistics_id')->nullable()->constrained()->cascadeOnDelete();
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
        Schema::dropIfExists('hourly_statistics');
    }
}
