<?php

namespace App\Filament\Books\BusinessMultiUserRecordResource\Pages;

use App\Filament\Books\BusinessMultiUserRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = BusinessMultiUserRecordResource::class;
}
