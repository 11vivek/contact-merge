<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMergeLogsTable extends Migration
{
    public function up()
    {
        Schema::create('merge_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_contact_id')->index();
            $table->unsignedBigInteger('secondary_contact_id')->index();
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->json('snapshot')->nullable();
            $table->timestamps();

            // optional foreign keys if you have users table
            // $table->foreign('master_contact_id')->references('id')->on('contacts')->onDelete('cascade');
            // $table->foreign('secondary_contact_id')->references('id')->on('contacts')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('merge_logs');
    }
}
