<?php

use App\Models\WebsiteEvent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebsiteEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('website_events', function (Blueprint $table) {
            $table->id();
            $table->enum('type', [WebsiteEvent::SUCCESS, WebsiteEvent::FAIL]);
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->string('status')->nullable();
            $table->string('duration')->nullable();
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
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
        Schema::dropIfExists('website_events');
    }
}
