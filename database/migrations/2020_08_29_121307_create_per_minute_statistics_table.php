<?php

use App\Models\Website;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerMinuteStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('per_minute_statistics', function (Blueprint $table) {
            $table->id();
            $table->enum('status', Website::STATES);
            $table->decimal('response_time');
            $table->string('response_status');
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hourly_statistics_id')->nullable()->constrained()->cascadeOnDelete();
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
        Schema::dropIfExists('per_minute_statistics');
    }
}
