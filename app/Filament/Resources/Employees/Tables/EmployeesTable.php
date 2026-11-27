<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([25,50,100])
            ->columns([
                ImageColumn::make('photo')
                    ->label(__('employees.fields.photo'))
                    ->circular()
                    ->imageSize(45)
                    ->disk('public')
                    ->visibility('public')
                    ->defaultImageUrl(url('images/user.png')),
                TextColumn::make('nip')
                    ->label(__('employees.fields.nip'))
                    ->searchable(),
                TextColumn::make('full_name')
                    ->label(__('employees.fields.full_name'))
                    ->searchable(),
                TextColumn::make('gender')
                    ->label(__('employees.fields.gender'))
                    ->badge(),
                TextColumn::make('department.name')
                    ->label(__('employees.fields.department_id'))
                    ->sortable(),
                TextColumn::make('position.name')
                    ->label(__('employees.fields.position_id'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('birth_date')
                    ->label(__('employees.fields.birth_date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('religion')
                    ->label(__('employees.fields.religion'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('marital_status')
                    ->label(__('employees.fields.marital_status'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('blood')
                    ->label(__('employees.fields.blood'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('employees.fields.email'))
                    ->copyable()
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->copyable()
                    ->label(__('employees.fields.phone'))
                    ->searchable(),
                TextColumn::make('join_date')
                    ->label(__('employees.fields.join_date'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('employees.fields.status'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('last_education_level')
                    ->label(__('employees.fields.last_education_level'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('bank_name')
                    ->label(__('employees.fields.bank_name'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('bank_account_number')
                    ->label(__('employees.fields.bank_account_number'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('ptkp_status')
                    ->label(__('employees.fields.ptkp_status'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('department_id')
                    ->label(__('employees.fields.department_id'))
                    ->multiple()
                    ->relationship('department', 'name'),
                SelectFilter::make('position_id')
                    ->label(__('employees.fields.position_id'))
                    ->relationship('position', 'name'),
                SelectFilter::make('gender')
                    ->label(__('employees.fields.gender'))
                    ->options(\App\Enums\Gender::class),
                SelectFilter::make('religion')
                    ->label(__('employees.fields.religion'))
                    ->multiple()
                    ->options(\App\Enums\Religion::class),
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
