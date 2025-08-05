<?php

use App\Models\Website;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebsitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('url')->unique();
            $table->text('notes')->nullable();

            $table->boolean('notify_when_fail')->default(true);
            $table->boolean('check_enabled')->default(true);

            $table->enum('status', Website::STATES)->default(Website::NOT_YET_CHECKED);
            $table->text('failure_reason')->nullable();
            $table->integer('number_of_failures_before_notify')->default(3);
            $table->integer('successive_failure_number')->default(0);
            // when failed notification is sent, number of tries before resending another failed notification.
            $table->integer('resend_notification_after_tries')->default(3);
            $table->integer('resend_notification_countdown')->default(0);

            $table->timestamp('status_last_change_date')->nullable();
            $table->timestamp('last_check_date')->nullable();

            $table->boolean('notify_cert_when_expire')->default(true); // todo: implement it in website store/update
            $table->boolean('cert_check_enabled')->default(true);
            $table->enum('cert_status', Website::CERT_STATES)->default(Website::CERT_NOT_YET_CHECKED);
            $table->timestamp('cert_expiration_date')->nullable();
            $table->string('cert_check_failure_reason')->nullable();
            $table->timestamp('cert_last_check_date')->nullable();
            $table->string('cert_issuer')->nullable();

            $table->softDeletes();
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
        Schema::dropIfExists('websites');
    }
}
