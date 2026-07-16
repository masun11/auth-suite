<?php

namespace Bytecrunch\AuthSuite\Filament\Resources\ActivityResource\Pages;

use Bytecrunch\AuthSuite\Filament\Resources\ActivityResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewActivity extends ViewRecord
{
    protected static string $resource = ActivityResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            TextEntry::make('event')->badge(),
            TextEntry::make('description'),
            TextEntry::make('causer.name')->label('Caused by')->default('System'),
            TextEntry::make('subject_type')
                ->label('Subject type')
                ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : '—'),
            TextEntry::make('created_at')->dateTime(),
            ViewEntry::make('properties')
                ->view('auth-suite::filament.resources.activity-resource.pages.properties-diff'),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
