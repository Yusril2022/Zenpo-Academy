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
    Schema::table('user_test_answers', function (Blueprint $table) {
        // Menambahkan kolom is_correct pada tabel user_test_answers
        $table->boolean('is_correct')->default(false); // false jika jawaban salah, true jika benar
    });
}

public function down()
{
    Schema::table('user_test_answers', function (Blueprint $table) {
        // Menghapus kolom is_correct
        $table->dropColumn('is_correct');
    });
}

};
