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
        Schema::create('vote', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger(column: 'poll_id');
            $table->unsignedBigInteger('option_id');
            $table->dateTime('date_vote')->default('Y-m-d H:m:s');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('poll_id')->references('id')->on('poll');
            $table->foreign('option_id')->references('id')->on('option');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote');
    }
};
