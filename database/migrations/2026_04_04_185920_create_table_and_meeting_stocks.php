<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_stocks', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->integer('quota');
            $table->timestamps();
        });

        Schema::create('meeting_stocks', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->integer('quota');
            $table->integer('price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_stocks');
        Schema::dropIfExists('meeting_stocks');
    }
};
