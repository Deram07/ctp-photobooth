<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('templates', function (Blueprint $table) {
            // Membuat kolom 'type' menjadi nullable (opsional)
            $table->string('type')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('templates', function (Blueprint $table) {
            // Mengembalikan kolom 'type' menjadi wajib diisi (NOT NULL)
            $table->string('type')->nullable(false)->change();
        });
    }
};
