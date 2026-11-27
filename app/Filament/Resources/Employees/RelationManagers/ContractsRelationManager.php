<?php

namespace App\Filament\Resources\Employees\RelationManagers;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ContractsRelationManager extends RelationManager
{
    protected static string $relationship = 'contracts';

    protected static ?string $relatedResource = EmployeeResource::class;

    // protected static ?string $title = 'Contracts';
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('contracts.model');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contract_number')
                    ->label(__('contracts.fields.contract_number'))
                    ->searchable(),
                TextColumn::make('start_date')
                    ->date('d M Y')
                    ->label(__('contracts.fields.start_date')),
                TextColumn::make('end_date')
                    ->date('d M Y')
                    ->label(__('contracts.fields.end_date')),
                TextColumn::make('type')
                    ->label(__('contracts.fields.type')),
                TextColumn::make('salary.basic_salary')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.basic_salary')),
                TextColumn::make('salary.allowance_position')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_position'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('salary.allowance_language')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_language'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('salary.allowance_transport')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_transport'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('salary.unfix_allowance')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.unfix_allowance'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('salary.total_fixed')
                    ->sortable()
                    ->money('IDR', decimalPlaces: 0)
                    ->label(__('contracts.fields.total_fixed')),
                TextColumn::make('status')
                    ->badge()
                    ->label(__('contracts.fields.status')),
            ])
            ->filters([
                //
            ])
            ->actions([
                //
            ]);
    }
}
