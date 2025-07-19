<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesantren_schedules', function (Blueprint $table) {
            $table->uuid('id')->primay()->unique();

            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');

            $table->enum('state', ['open', 'close'])->default('open');
            $table->longText('note')->nullable();

            $table->boolean('force_open')->default(false)->comment('selalu buka pendaftaran Pesantren');
            $table->boolean('allow_date_edit')->default(false)->comment('izinkan siswa untuk mengedit tanggal prakeirn sendiri');

            $table->enum('default_pesantren_state', ['request', 'proccess', 'accepted', 'rejected', 'done'])->default('accepted');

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
        Schema::dropIfExists('pesantren_schedules');
    }
};
