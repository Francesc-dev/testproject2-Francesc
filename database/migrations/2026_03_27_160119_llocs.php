<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('llocs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('categoria');
            $table->string('ciutat');
            $table->string('descripcio');
            $table->string('valoracio');
            $table->timestamp('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('llocs');
    }
};
