<?php

namespace Bytecrunch\AuthSuite\Tests;

use Bytecrunch\AuthSuite\Concerns\HasAuthSuite;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    use HasAuthSuite;

    protected $table = 'users';

    protected $fillable = ['name', 'email', 'password'];
}
