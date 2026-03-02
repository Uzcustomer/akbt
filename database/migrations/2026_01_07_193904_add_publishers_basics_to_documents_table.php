<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPublishersBasicsToDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('publisher_id')->nullable();
            $table->foreign('publisher_id')
                ->references('id')->on('publishers')
                ->onDelete('set null');

            $table->unsignedBigInteger('basic_id')->nullable();
            $table->foreign('basic_id')
                ->references('id')->on('basics')
                ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documents', function (Blueprint $table) {
            //
        });
    }
}
