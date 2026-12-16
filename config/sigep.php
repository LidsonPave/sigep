<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Utilizador administrador inicial
    |--------------------------------------------------------------------------
    |
    | A senha do administrador criado pelo AdminUserSeeder nunca deve estar
    | escrita no codigo. Defina SIGEP_ADMIN_PASSWORD no ficheiro .env antes de
    | correr "php artisan db:seed".
    |
    */

    'admin_password' => env('SIGEP_ADMIN_PASSWORD'),

];
