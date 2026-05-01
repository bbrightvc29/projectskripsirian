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
        Schema::create('room_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('room_type');
            $table->date('date');
            $table->integer('quota');
            $table->timestamps();
            $table->unique(['room_type', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_stocks');
    }
};
