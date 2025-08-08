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
        Schema::create('user_test_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('fukushuu_test_id'); // sesuaikan dengan nama tabel FK
            $table->unsignedBigInteger('fukushuu_test_question_id');
            $table->string('answer')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('fukushuu_test_id')->references('id')->on('fukushuu_tests')->onDelete('cascade');
            $table->foreign('fukushuu_test_question_id')->references('id')->on('fukushuu_test_questions')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_test_answers');
    }
};
