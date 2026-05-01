<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('room_number'); // Kolom ini yang hilang!
        $table->string('room_type');
        $table->bigInteger('price');
        $table->string('status')->default('available');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
