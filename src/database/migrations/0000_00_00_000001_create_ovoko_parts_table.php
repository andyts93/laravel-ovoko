<?php


use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('ovoko_parts', function (Blueprint $table) {
            $table->bigInteger('id')->primary();
            $table->morphs('ovokable');
            $table->unsignedInteger('status')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ovoko_parts');
    }
};
