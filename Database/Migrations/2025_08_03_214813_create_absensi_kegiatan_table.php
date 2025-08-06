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
        Schema::create('pesantren_asrama_absensi_kegiatan', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('student_id')->constrained('students');
            $table->date('date');
            $table->string('absensi');
            $table->text('keterangan')->nullable();

            $table->foreignUuid('kegiatan_id')->constrained('pesantren_asrama_kegiatan');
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
        Schema::dropIfExists('pesantren_asrama_absensi_kegiatan');
    }
};
