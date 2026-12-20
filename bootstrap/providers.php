<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
];
use App\Models\User;
use Illuminate\Support\Facades\Gate;

Gate::define('manage-users', function (User $user) {
    return $user->role === 'admin';
});