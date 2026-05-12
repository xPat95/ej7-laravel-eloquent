<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Laravel y Eloquent listos para el Ejercicio 7.');
})->purpose('Display an inspiring message');

