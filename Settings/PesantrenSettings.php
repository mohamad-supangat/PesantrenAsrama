<?php

namespace HantamKoding\Pesantren\Settings;

use Spatie\LaravelSettings\Settings;

class PesantrenSettings extends Settings
{
    public string $imsakProvinsi;

    public string $imsakKota;

    public static function group(): string
    {
        return 'pesantren';
    }
}
