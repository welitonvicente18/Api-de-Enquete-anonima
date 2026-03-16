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
        Schema::create('token', function (Blueprint $table) {
             $table->id();
            $table->string('token', 200)->unique();
            $table->unsignedBigInteger('poll_id');
            $table->unsignedBigInteger('participant_id');
            $table->boolean('was_used')->default(false);
            $table->dateTime('date');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('poll_id')->references('id')->on('poll');
            $table->foreign('participant_id')->references('id')->on('participant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('token');
    }
};
