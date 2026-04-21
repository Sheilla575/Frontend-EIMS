<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('client_id')->unsigned();
            $table->char('title_project');
            $table->char('code_project');
            $table->char('project_manager');
            $table->date('start_date');
            $table->date('end_date');
            $table->char('contract_value');
            $table->text('deskripsi', 1000)->nullable();
            $table->string('lokasi');
            $table->string('status');
            $table->char('file')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projects', function (Blueprint $table) {
            $table->dropForeign('client_id_foreign');
            $table->dropColumn('client_id');
        });
    }
};
