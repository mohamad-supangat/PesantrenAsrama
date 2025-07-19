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
        Schema::table(
            'pesantren_schedules',
            function (Blueprint $table) {
                $table->boolean('enable_attendence')->default(true)
                    ->comment('aktivkan fitur absensi');
                $table->boolean('enable_journal')->default(true)
                    ->comment('aktivkan fitur inputan jurnal');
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
        Schema::table(
            'pesantren_schedules',
            function (Blueprint $table) {
                $table->dropColumn('enable_attendence');
                $table->dropColumn('enable_journal');
            }
        );
    }
};
