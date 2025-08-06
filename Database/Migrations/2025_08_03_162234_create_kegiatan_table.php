<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesantren_asrama_kegiatan', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->string('nama');
            $table->boolean('semua_asrama')->default(false);
            $table->json('asrama')->default('[]');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('keterangan')->nullable();

            $table->actors(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesantren_asrama_kegiatan');
    }
};
