<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\Employees\Pages\ExitEmployees;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-o-plus'),
            ActionGroup::make([
                Action::make('exit')
                    ->label(__('employees.actions.exit_employees'))
                    ->color('danger')
                    ->url(ExitEmployees::getUrl())
                    ->icon('heroicon-o-user-minus'),
            ])
            ->label(__('employees.actions.more_actions'))
            ->icon('heroicon-m-ellipsis-vertical')
            ->color('warning')
            ->button(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'active' => Tab::make(__('employees.status.active'))
                ->badgeColor('success')
                ->icon('heroicon-o-check-circle')
                ->badge(\App\Models\Employee::where('status', 'active')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active')),
            'inactive' => Tab::make(__('employees.status.inactive'))
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'inactive')),
            'terminated' => Tab::make(__('employees.status.terminated'))
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'terminated')),
            'resigned' => Tab::make(__('employees.status.resigned'))
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'resigned')),
        ];
    }
}
