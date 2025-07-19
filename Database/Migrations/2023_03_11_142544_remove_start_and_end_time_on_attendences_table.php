<?php

use Illuminate\Database\Migrations\Migration;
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
        $columns = ['start_time', 'end_time', 'hours_in_day'];
        $table = 'pesantren_attendences';
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                Schema::dropColumns($table, [$column]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
