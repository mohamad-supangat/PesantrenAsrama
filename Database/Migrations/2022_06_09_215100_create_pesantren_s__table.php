<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create(
            'pesantrens',
            function (Blueprint $table) {
                $table->uuid('id')->primary()->unique()->index();

                $table->uuid('transfered_from')
                    ->nullable()
                    ->references('id')
                    ->on('pesantrens')
                    ->onDelete('cascade');

                $table->foreignUuid('schedule_id')->constrained('pesantren_schedules')
                    ->onDelete('cascade');

                $table->foreignUuid('student_id')->constrained('students')
                    ->onDelete('cascade');

                // $table->foreignUuid('supervisor_id')->constrained('teachers');
                // $table->foreignUuid('industry_id')->constrained('industries');

                $table->foreignUuid('class_id')->constrained('school_classes');
                $table->foreignUuid('major_id')->constrained('school_majors');

                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();

                $table->text('reject_note')->nullable();
                $table->enum('state', ['request', 'proccess', 'accepted', 'rejected', 'done'])->default('accepted');

                $table->datetime('supervision_at')->nullable();
                $table->foreignUuid('industry_mentor_id')
                    ->nullable()
                    ->references('id')
                    ->on('industry_mentors');

                $table->text('attendence_report')->nullable();

                $table->timestamps();
                $table->softDeletes();
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesantrens');
    }
};
