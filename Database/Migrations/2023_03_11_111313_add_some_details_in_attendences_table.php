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
            'pesantren_attendences',
            function (Blueprint $table) {
                $table->json('boolean_details')->nullable();
                $table->json('string_details')->nullable();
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
            'pesantren_attendences',
            function (Blueprint $table) {
                $table->dropColumn('boolean_details');
                $table->dropColumn('string_details');
            }
        );
    }
};
