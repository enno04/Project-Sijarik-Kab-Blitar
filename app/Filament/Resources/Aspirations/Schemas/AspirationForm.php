<?php

namespace App\Filament\Resources\Aspirations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AspirationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('respondent_id')
                    ->required()
                    ->numeric(),
                Textarea::make('civil_rights')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('child_participation')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('family_environment')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('early_marriage_prevention')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('child_friendly_public_space')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('health_and_welfare')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('education_and_culture')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('special_protection')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
