<?php

namespace App\Filament\Resources\Respondents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RespondentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                DatePicker::make('dob')
                    ->required(),
                TextInput::make('gender')
                    ->required(),
                TextInput::make('district_id')
                    ->required()
                    ->numeric(),
                TextInput::make('village_id')
                    ->required()
                    ->numeric(),
                TextInput::make('education_status')
                    ->required(),
                TextInput::make('education_type')
                    ->default(null),
                TextInput::make('formal_level')
                    ->default(null),
                TextInput::make('school_name')
                    ->default(null),
                TextInput::make('non_formal_level')
                    ->default(null),
                TextInput::make('reason_never_school')
                    ->default(null),
                TextInput::make('last_level')
                    ->default(null),
                TextInput::make('last_grade')
                    ->default(null),
                Textarea::make('reason_dropout')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('session_hash')
                    ->default(null),
            ]);
    }
}
