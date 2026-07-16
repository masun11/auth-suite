<?php

namespace Bytecrunch\AuthSuite\Filament\Resources\ActivityResource\Pages;

use Bytecrunch\AuthSuite\Filament\Resources\ActivityResource;
use Filament\Resources\Pages\ListRecords;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
