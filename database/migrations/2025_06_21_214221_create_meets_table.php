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
    Schema::create('meets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('fukushuu_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->string('link'); // misal link Zoom/Google Meet
        $table->timestamp('schedule'); // waktu pelaksanaan meet
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meets');
    }
};
