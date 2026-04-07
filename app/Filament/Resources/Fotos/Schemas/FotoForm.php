<?php

namespace App\Filament\Resources\Fotos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('galery_id')
                    ->required()
                    ->numeric(),
                TextInput::make('file')
                    ->required(),
                TextInput::make('judul'),
            ]);
    }
}
