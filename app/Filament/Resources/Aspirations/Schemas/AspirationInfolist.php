<?php

namespace App\Filament\Resources\Aspirations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AspirationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('respondent_id')
                    ->numeric(),
                TextEntry::make('civil_rights')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('child_participation')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('family_environment')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('early_marriage_prevention')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('child_friendly_public_space')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('health_and_welfare')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('education_and_culture')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('special_protection')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
