<?php

namespace Bytecrunch\AuthSuite\Filament\Resources\UserResource\Pages;

use Bytecrunch\AuthSuite\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
