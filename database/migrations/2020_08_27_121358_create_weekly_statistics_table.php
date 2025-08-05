<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWeeklyStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('weekly_statistics', function (Blueprint $table) {
            $table->id();
            $table->decimal('response_time');
            $table->integer('total_up');
            $table->integer('total_down');
            $table->decimal('percentage');
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            $table->foreignId('monthly_statistics_id')->nullable()->constrained();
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
        Schema::dropIfExists('weekly_statistics');
    }
}
