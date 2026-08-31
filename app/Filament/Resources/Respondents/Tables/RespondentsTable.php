<?php

namespace App\Filament\Resources\Respondents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RespondentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('dob')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->searchable(),
                TextColumn::make('district_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('village_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('education_status')
                    ->searchable(),
                TextColumn::make('education_type')
                    ->searchable(),
                TextColumn::make('formal_level')
                    ->searchable(),
                TextColumn::make('school_name')
                    ->searchable(),
                TextColumn::make('non_formal_level')
                    ->searchable(),
                TextColumn::make('reason_never_school')
                    ->searchable(),
                TextColumn::make('last_level')
                    ->searchable(),
                TextColumn::make('last_grade')
                    ->searchable(),
                TextColumn::make('session_hash')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
