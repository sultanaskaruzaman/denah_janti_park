<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('location_name');
            $table->unsignedSmallInteger('pos_x');
            $table->unsignedSmallInteger('pos_y');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_checkpoints');
    }
};
