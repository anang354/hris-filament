<?php

namespace App\Filament\Pages;

use App\Models\Shift;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class Shifts extends Page implements HasTable, HasForms
{
    protected string $view = 'filament.pages.shifts';
    use InteractsWithTable, InteractsWithForms, HasPageShield;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    public function getTitle(): string | Htmlable
    {
        return __('shifts.model');
    }
    public static function getNavigationLabel(): string
    {
        return __('shifts.model_plural');
    }
    public static function getModelLabel(): string
    {
        return __('shifts.model');
    }
    public static function getPluralModelLabel(): string
    {
        return __('shifts.model_plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('shifts.navigation_group');
    }

    public ?array $data = [];
    public ?int $editingId = null;
    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema 
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')
                    ->label(__('shifts.fields.code'))
                    ->required()
                    ->maxLength(20)
                    ->unique(
                        table: Shift::class,
                        column: 'code',
                        ignorable: fn () => $this->editingId ? Shift::find($this->editingId) : null,
                    )
                    ->helperText('Ex: DAY, SECOND, NIGHT'),
                TextInput::make('name')
                    ->label(__('shifts.fields.name'))
                    ->required()
                    ->maxLength(100),
                TimePicker::make('start_time')
                    ->label(__('shifts.fields.start_time'))
                    ->required(),
                TimePicker::make('end_time')
                    ->label(__('shifts.fields.end_time'))
                    ->required(),
                Toggle::make('is_cross_day')
                    ->columnSpanFull()
                    ->label(__('shifts.fields.is_cross_day')),
                TextInput::make('late_tolerance_minutes')
                    ->numeric()
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.late_tolerance_minutes')),
                TextInput::make('early_leave_tolerance_minutes')
                    ->numeric()
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.early_leave_tolerance_minutes')),
                TextInput::make('grace_period_after_end')
                    ->numeric()
                    ->helperText(__('shifts.helpers.grace_period_after_end'))
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.grace_period_after_end')),
                TextInput::make('break_duration_minutes')
                    ->numeric()
                    ->helperText(__('shifts.helpers.break_duration_minutes'))
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.break_duration_minutes')),
                TextInput::make('min_overtime_minutes')
                    ->numeric()
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.min_overtime_minutes')),
                TextInput::make('max_overtime_minutes')
                    ->numeric()
                    ->suffix(__('shifts.helpers.minute'))
                    ->label(__('shifts.fields.max_overtime_minutes')),
                Toggle::make('is_flexible')
                    ->helperText(__('shifts.helpers.is_flexible'))
                    ->label(__('shifts.fields.is_flexible')),
                Toggle::make('is_active')
                    ->default(true)
                    ->label(__('shifts.fields.is_active')),
            ]);
    }

    public function table(Table $table): Table 
    {
        return $table
            ->query(Shift::query())
            ->columns([
                TextColumn::make('code')
                    ->label(__('shifts.fields.code')),
                TextColumn::make('name')
                    ->label(__('shifts.fields.name')),
                TextColumn::make('start_time')
                    ->label(__('shifts.fields.start_time')),
                TextColumn::make('end_time')
                    ->label(__('shifts.fields.end_time')),
                IconColumn::make('is_cross_day')
                    ->boolean()
                    ->label(__('shifts.fields.is_cross_day')),
                TextColumn::make('late_tolerance_minutes')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label(__('shifts.fields.late_tolerance_minutes')),
                TextColumn::make('early_leave_tolerance_minutes')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label(__('shifts.fields.early_leave_tolerance_minutes')),
                TextColumn::make('grace_period_after_end')
                    ->label(__('shifts.fields.grace_period_after_end')),
                TextColumn::make('break_duration_minutes')
                    ->label(__('shifts.fields.break_duration_minutes')),
                TextColumn::make('min_overtime_minutes')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label(__('shifts.fields.min_overtime_minutes')),
                TextColumn::make('max_overtime_minutes')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label(__('shifts.fields.max_overtime_minutes')),
                IconColumn::make('is_flexible')
                    ->boolean()
                    ->label(__('shifts.fields.is_flexible')),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('shifts.fields.is_active')),
            ])
            ->actions([
                Action::make('edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->modalHeading('Edit Shhift')
                    ->modalSubmitActionLabel('Save Changes')
                    ->modalWidth('2xl')
                    ->slideOver()
                    ->fillForm(fn (Shift $record) => $record->only([
                        'code', 'name', 'start_time', 'end_time', 'is_cross_day', 'late_tolerance_minutes', 'early_leave_tolerance_minutes', 'grace_period_after_end', 'break_duration_minutes', 'min_overtime_minutes', 'max_overtime_minutes', 'is_flexible', 'is_active'
                    ]))
                    ->form(fn(Schema $form) => $this->form($form))
                    ->action(function (Shift $record, array $data){
                        $record->update($data);
                        Notification::make()
                            ->title(__('shifts.notifications.update_success'))
                            ->success()
                            ->send();
                    }),
                Action::make('delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(__('shifts.messages.delete_record'))
                    ->modalDescription(__('shifts.messages.confirm_delete'))
                    ->action(function (Shift $record) {
                        $record->delete();
                        Notification::make()
                            ->title(__('shifts.notifications.delete_success'))
                            ->success()
                            ->send();
                    }),
            ]);
    }

    #[Override]
    public function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->modalWidth('2xl')
                ->slideOver()
                ->form(fn (Schema $form) => $this->form($form))
                ->action(function (array $data) {
                    Shift::create($data);
                    Notification::make()
                        ->title(__('shifts.notifications.create_success'))
                        ->success()
                        ->send();
                })
        ];
    }

    public function getFormActions(): array
    {
        return [];
    }

}
