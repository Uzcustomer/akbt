<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTranslationParallelTitleJsonbToBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('parallel_title')->nullable();
            $table->string('translation_title')->nullable();
            $table->jsonb('extra_columns')->nullable();
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->jsonb('extra_columns')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('books', function (Blueprint $table) {
            //
        });
    }
}
