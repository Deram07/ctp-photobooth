<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('templates', function (Blueprint $table) {
            // Ubah kolom type:
            $table->string('type')->nullable()->change(); // JIKA Anda ingin membuatnya opsional
            // ATAU:
            // $table->string('type')->default('frame')->change(); // JIKA Anda ingin memberikan nilai default
        });
    }

    public function down()
    {
        Schema::table('templates', function (Blueprint $table) {
            // Ubah kembali sesuai struktur awal
            $table->string('type')->nullable(false)->change();
        });
    }
};
