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
        Schema::create('pesantren_journal_competences', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->string('name');
            $table->string('major_code')->nullable();
            $table->timestamps();
        });

        Schema::create('pesantren_journals', function (Blueprint $table) {
            $table->uuid('id')
                ->primary()
                ->unique();
            $table->foreignUuid('pesantren_id')
                ->constrained('pesantrens')
                ->onDelete('cascade');

            $table->text('competence');
            $table->date('activity_date');
            $table->time('activity_time')->nullable();
            $table->longText('description');

            $table->boolean('is_confirmed')->default(false);
            $table->longText('confirm_note')->nullable();
            $table->foreignUuid('teacher_id')->nullable()->constrained('teachers');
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
        Schema::dropIfExists('pesantren_journals');
        Schema::dropIfExists('pesantren_journal_competences');
    }
};
