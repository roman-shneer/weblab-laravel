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
        Schema::create('prints', function (Blueprint $table) {
            $table->id();            
            $table->string('title');
            $table->string('description');
            $table->string('date');
            $table->string('photo');
            $table->string('parents');
            $table->integer('user_id');
            $table->integer('task_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prints');
    }
};
