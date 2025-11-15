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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            #$table->integer('user_id');
            $table->string('setting_key');
            $table->string('setting_value');
            $table->unsignedBigInteger('user_id')->after('id'); // assuming 'id' is your primary key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            #$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
