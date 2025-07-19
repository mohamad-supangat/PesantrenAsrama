<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function downi($table)
    {
        $table->dropConstrainedForeignId('student_id');
        $table->dropConstrainedForeignId('class_id');
        $table->dropConstrainedForeignId('major_id');
    }

    public function upi($table)
    {
        $table->foreignUuid('student_id')
            ->nullable()
            ->constrained('students')
            ->nullOnDelete();

        $table->foreignUuid('class_id')->nullable()->constrained('school_classes');
        $table->foreignUuid('major_id')->nullable()->constrained('school_majors');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pesantren_journals', function (Blueprint $table) {
            $this->upi($table);
        });

        Schema::table('pesantren_attendences', function (Blueprint $table) {
            $this->upi($table);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pesantren_journals', function (Blueprint $table) {
            $this->downi($table);
        });

        Schema::table('pesantren_attendences', function (Blueprint $table) {
            $this->downi($table);
        });
    }
};
