<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('namaz_times', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Бомдод, Пешин и т.д.
        $table->time('time');   // Время
        $table->date('date')->nullable(); // Можно на каждый день, либо null = по умолчанию
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('namaz_times');
    }
};
