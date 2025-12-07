<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\SessionServiceProvider::class,
    MongoDB\Laravel\MongoDBServiceProvider::class,

    //MongoDB\Laravel\Auth\PasswordResetServiceProvider::class
];
