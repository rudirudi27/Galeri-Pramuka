<?php

namespace App\Filament\Resources\Galeries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GaleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('posts_id')
                    ->required()
                    ->numeric(),
                TextInput::make('position')
                    ->numeric(),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
