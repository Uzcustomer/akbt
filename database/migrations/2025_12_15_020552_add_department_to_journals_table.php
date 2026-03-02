<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDepartmentToJournalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('journals', function (Blueprint $table) {
            $table->string('where')->nullable();//mahalliy, horijiy,

            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreign('branch_id')
                ->references('id')->on('branches')
                ->onDelete('set null');

            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')->on('departments')
                ->onDelete('set null');

            $table->jsonb('options')->nullable();
        });

        Schema::table('journal_translations', function (Blueprint $table) {
            $table->jsonb('options')->nullable();
            $table->string('storage_space')->nullable(); //qayerda joylashgani сакланадиган жой
            $table->string('place_publication')->nullable(); //нашир килинган жойини
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('journals', function (Blueprint $table) {
            //
        });
    }
}
