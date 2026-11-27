<?php

namespace App\Filament\Resources\Employees\RelationManagers;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SalaryHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'salaryHistories';

    protected static ?string $relatedResource = EmployeeResource::class;

    // protected static ?string $title = 'Salary Histories';
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('contracts.sections.salary_histories');
    }


    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('source')
                    ->label(__('contracts.fields.source')),
                TextColumn::make('effective_date')
                    ->label(__('contracts.fields.effective_date'))
                    ->date('d M Y'),
                TextColumn::make('end_date')
                    ->label(__('contracts.fields.end_date'))
                    ->date('d M Y'),
                TextColumn::make('basic_salary')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.basic_salary')),
                TextColumn::make('allowance_position')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_position'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('allowance_language')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_language'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('allowance_transport')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.allowance_transport'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('unfix_allowance')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable()
                    ->label(__('contracts.fields.unfix_allowance'))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total_fixed')
                    ->sortable()
                    ->money('IDR', decimalPlaces: 0)
                    ->label(__('contracts.fields.total_fixed')),
                IconColumn::make('is_active')
                    ->label(__('contracts.fields.is_active')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // CreateAction::make(),
            ]);
    }
}
