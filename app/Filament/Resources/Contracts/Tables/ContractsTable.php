<?php

namespace App\Filament\Resources\Contracts\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContractsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([25,50,100])
            ->columns([
                TextColumn::make('contract_number')
                    ->label(__('contracts.fields.contract_number'))
                    ->searchable(),
                TextColumn::make('employee.full_name')
                    ->label(__('contracts.fields.employee_id'))
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label(__('contracts.fields.department_id')),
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
                    ->label(__('contracts.fields.basic_salary'))
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ])
            ->filters([
                SelectFilter::make('department_id')
                    ->multiple()
                    ->label(__('contracts.fields.department_id'))
                    ->relationship('department', 'name'),
                SelectFilter::make('type')
                    ->label(__('contracts.fields.type'))
                    ->options(\App\Enums\ContractType::class),
            ])
            ->recordActions([
                Action::make('print')
                    ->label(__('contracts.buttons.print'))
                    ->icon('heroicon-o-printer')
                    ->url(fn($record): string => route('contract-print', $record->id))
                    ->openUrlInNewTab()
                    ->color('success'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
