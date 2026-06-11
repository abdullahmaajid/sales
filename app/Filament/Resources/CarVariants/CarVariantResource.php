<?php

namespace App\Filament\Resources\CarVariants;

use App\Filament\Resources\CarVariants\Pages\CreateCarVariant;
use App\Filament\Resources\CarVariants\Pages\EditCarVariant;
use App\Filament\Resources\CarVariants\Pages\ListCarVariants;
use App\Filament\Resources\CarVariants\Schemas\CarVariantForm;
use App\Filament\Resources\CarVariants\Tables\CarVariantsTable;
use App\Models\CarVariant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CarVariantResource extends Resource
{
    protected static ?string $model = CarVariant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CarVariantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarVariantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCarVariants::route('/'),
            'create' => CreateCarVariant::route('/create'),
            'edit' => EditCarVariant::route('/{record}/edit'),
        ];
    }
}
