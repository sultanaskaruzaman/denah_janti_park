<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('path_edges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_node_id')->constrained('path_nodes')->cascadeOnDelete();
            $table->foreignId('to_node_id')->constrained('path_nodes')->cascadeOnDelete();
            $table->boolean('is_bidirectional')->default(true);
            $table->timestamps();

            $table->unique(['from_node_id', 'to_node_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('path_edges');
    }
};
