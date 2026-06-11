<?php

namespace App\Filament\Resources\CarVariants\Pages;

use App\Filament\Resources\CarVariants\CarVariantResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCarVariant extends EditRecord
{
    protected static string $resource = CarVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
