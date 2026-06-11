<?php

namespace App\Filament\Resources\CarVariants\Pages;

use App\Filament\Resources\CarVariants\CarVariantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarVariants extends ListRecords
{
    protected static string $resource = CarVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
