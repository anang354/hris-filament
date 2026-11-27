<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class Holiday extends Page implements HasTable
{
    protected string $view = 'filament.pages.holiday';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Calendar;
    use InteractsWithTable;

    public static function canAccess(): bool
    {
        // Cek apakah user memiliki role 'super_admin'
        return Auth::user()?->hasRole('super_admin') ?? false;
    }
    public function getTitle(): string | Htmlable
    {
        return __('holidays.model');
    }
    public static function getNavigationLabel(): string
    {
        return __('holidays.model_plural');
    }
    public static function getModelLabel(): string
    {
        return __('holidays.model');
    }
    public static function getPluralModelLabel(): string
    {
        return __('holidays.model_plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('holidays.navigation_group');
    }

    protected function getHolidayFormSchema(): array
    {
        return [
            Grid::make(2)->schema([
                DatePicker::make('holiday_date')
                    ->required()
                    ->label(__('holidays.fields.holiday_date')),
                TextInput::make('description')
                    ->required()
                    ->label(__('holidays.fields.description')),
            ])
            ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createHoliday')
                ->label(__('holidays.create_button'))
                ->icon('heroicon-m-plus')
                ->modalHeading(__('holidays.modal_create'))
                ->slideOver()
                ->form($this->getHolidayFormSchema())
                ->action(function (array $data) {
                    \App\Models\Holiday::create($data);
                    Notification::make()->title(__('holidays.create_notification'))->success()->send();
                }),
        ];
    }
    
    public function table(Table $table): Table
    {
        return $table->query(\App\Models\Holiday::query())
            ->columns([
                TextColumn::make('holiday_date')
                    ->label(__('holidays.fields.holiday_date'))
                    ->formatStateUsing(fn($state) => date('d-m-Y', strtotime($state))),
                TextColumn::make('description')
                    ->label(__('holidays.fields.description')),
            ])
            ->actions([
                EditAction::make()
                    ->modalHeading(__('holidays.modal_edit'))
                    ->slideOver()
                    ->form($this->getHolidayFormSchema()),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
