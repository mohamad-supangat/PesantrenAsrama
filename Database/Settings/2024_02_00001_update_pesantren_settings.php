<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class() extends SettingsMigration {
    public function up(): void
    {
        $this->migrator->update('pesantren.imsakKota', fn (string $city) => 'banyumas');
    }
};
