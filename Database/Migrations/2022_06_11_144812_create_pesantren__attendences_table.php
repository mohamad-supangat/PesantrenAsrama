<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pesantren_attendences', function (Blueprint $table) {
            $table->uuid('id')
                ->primary()
                ->unique();

            $table->foreignUuid('pesantren_id')
                ->constrained('pesantrens')
                ->onDelete('cascade');

            $table->date('date');

            $table->time('start_time');
            $table->time('end_time');

            $table->string('type');

            $table->longText('description');

            $table->text('hours_in_day')->comment('Jam kerja dalam sehari');

            $table->boolean('is_confirmed')->default(false);
            $table->longText('confirm_note')->nullable();
            $table->foreignUuid('teacher_id')
                ->nullable()->constrained('teachers')
                ->comment('Guru yang mengkonfirmasi');
            $table->dateTime('confirm_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesantren_attendences');
    }
};
