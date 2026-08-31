<?php

namespace App\Filament\Resources\Respondents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RespondentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('dob')
                    ->date(),
                TextEntry::make('gender'),
                TextEntry::make('district_id')
                    ->numeric(),
                TextEntry::make('village_id')
                    ->numeric(),
                TextEntry::make('education_status'),
                TextEntry::make('education_type')
                    ->placeholder('-'),
                TextEntry::make('formal_level')
                    ->placeholder('-'),
                TextEntry::make('school_name')
                    ->placeholder('-'),
                TextEntry::make('non_formal_level')
                    ->placeholder('-'),
                TextEntry::make('reason_never_school')
                    ->placeholder('-'),
                TextEntry::make('last_level')
                    ->placeholder('-'),
                TextEntry::make('last_grade')
                    ->placeholder('-'),
                TextEntry::make('reason_dropout')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('session_hash')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
