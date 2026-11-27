<?php

namespace App\Filament\Resources\Contracts\Pages;

use App\Filament\Resources\Contracts\ContractResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListContracts extends ListRecords
{
    protected static string $resource = ContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'active' => Tab::make(__('contracts.contract_status.active'))
                ->badgeColor('success')
                ->icon('heroicon-o-check-circle')
                ->badge(\App\Models\Contract::where('status', 'active')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active')),
            'expired' => Tab::make(__('contracts.contract_status.expired'))
                ->badgeColor('danger')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'expired')),
            'terminated' => Tab::make(__('contracts.contract_status.terminated'))
                ->badgeColor('info')
                ->icon('heroicon-o-information-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'terminated')),
            'draft' => Tab::make(__('contracts.contract_status.draft'))
                ->badgeColor('warning')
                ->icon('heroicon-o-folder-open')
                ->badge(\App\Models\Contract::where('status', 'draft')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft')),
        ];
    }
}
