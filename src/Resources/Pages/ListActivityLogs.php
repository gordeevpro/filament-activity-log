<?php

namespace GordeevPro\FilamentActivityLog\Resources\Pages;

use Filament\Resources\Pages\ListRecords;
use GordeevPro\FilamentActivityLog\Resources\ActivityLogResource;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;
}
