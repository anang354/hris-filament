<?php

namespace App\Filament\Pages;

use App\Models\SalaryComponent;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalaryComponents extends Page implements HasForms, HasTable
{
    protected string $view = 'filament.pages.salary-components';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCurrencyDollar;
    use InteractsWithForms, InteractsWithTable;

    public static function canAccess(): bool
    {
        // Cek apakah user memiliki role 'super_admin'
        return Auth::user()?->hasRole('super_admin') ?? false;
    }
    public function getTitle(): string | Htmlable
    {
        return __('salary-components.model');
    }
    public static function getNavigationLabel(): string
    {
        return __('salary-components.model_plural');
    }
    public static function getModelLabel(): string
    {
        return __('salary-components.model');
    }
    public static function getPluralModelLabel(): string
    {
        return __('salary-components.model_plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('salary-components.navigation_group');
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
            ->components([
                Section::make(__('salary-components.sections.component_info'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label(__('salary-components.fields.code'))
                            ->required()
                            ->maxLength(20)
                            ->unique(
                                table: SalaryComponent::class,
                                column: 'code',
                                ignorable: fn () => $this->editingId
                                    ? SalaryComponent::find($this->editingId)
                                    : null,
                            )
                            ->helperText('Contoh: BASIC, ALLOW_POSITION, POT_BPJS_KES'),

                        TextInput::make('name')
                            ->label(__('salary-components.fields.name'))
                            ->required()
                            ->maxLength(100),

                        Select::make('type')
                            ->label(__('salary-components.fields.type'))
                            ->required()
                            ->options(\App\Enums\ComponentType::class)
                            ->native(false),

                        Select::make('category')
                            ->label(__('salary-components.fields.category'))
                            ->required()
                            ->options(\App\Enums\ComponentCategory::class)
                            ->default('fixed')
                            ->native(false),
                    ]),

                Section::make(__('salary-components.sections.treatment_info'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_taxable')
                            ->label(__('salary-components.fields.is_taxable'))
                            ->default(true),
                        Toggle::make('is_bpjs_tk_base')
                            ->label(__('salary-components.fields.is_bpjs_tk_base'))
                            ->default(false),
                        Toggle::make('is_bpjs_kes_base')
                            ->label(__('salary-components.fields.is_bpjs_kes_base'))
                            ->default(false),
                        Toggle::make('is_thr_base')
                            ->label(__('salary-components.fields.is_thr_base'))
                            ->default(false),
                    ]),

                Section::make(__('salary-components.sections.calculation'))
                    ->columns(2)
                    ->schema([
                        Select::make('calculation_type')
                            ->label(__('salary-components.fields.calculation_type'))
                            ->required()
                            ->options([
                                'fixed'      => 'Fixed (Nominal Tetap)',
                                'percentage' => 'Percentage',
                                'formula'    => 'Formula',
                            ])
                            ->default('fixed')
                            ->reactive()
                            ->native(false),

                        TextInput::make('default_amount')
                            ->label(__('salary-components.fields.default_amount'))
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->visible(fn (Get $get) => $get('calculation_type') === 'fixed'),

                        Textarea::make('formula')
                            ->label(__('salary-components.fields.formula'))
                            ->rows(2)
                            ->visible(fn (Get $get) => $get('calculation_type') === 'formula')
                            ->columnSpanFull(),
                    ]),

                Section::make(__('salary-components.sections.others'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('sort_order')
                            ->label(__('salary-components.fields.sort_order'))
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label(__('salary-components.fields.is_active'))
                            ->default(true),

                        Textarea::make('description')
                            ->label(__('salary-components.fields.description'))
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(SalaryComponent::query())
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('code')
                    ->label(__('salary-components.fields.code'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('name')
                    ->label(__('salary-components.fields.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label(__('salary-components.fields.type'))
                    ->badge(),

                TextColumn::make('category')
                    ->label(__('salary-components.fields.category'))
                    ->badge()
                    ->color('gray'),

                IconColumn::make('is_taxable')
                    ->label(__('salary-components.fields.is_taxable'))
                    ->boolean(),

                IconColumn::make('is_bpjs_tk_base')
                    ->label(__('salary-components.fields.is_bpjs_tk_base'))
                    ->boolean(),

                IconColumn::make('is_bpjs_kes_base')
                    ->label(__('salary-components.fields.is_bpjs_kes_base'))
                    ->boolean(),

                TextColumn::make('default_amount')
                    ->label(__('salary-components.fields.default_amount'))
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('salary-components.fields.is_active'))
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label(__('salary-components.fields.sort_order'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('salary-components.fields.type'))
                    ->options(\App\Enums\ComponentType::class),

                TernaryFilter::make('is_active')
                    ->label(__('salary-components.fields.is_active')),
            ])
            ->actions([
                Action::make('edit')
                    ->label(__('salary-components.buttons.edit'))
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->modalHeading(__('salary-components.sections.edit_salary_component'))
                    ->modalSubmitActionLabel(__('salary-components.buttons.save_changes'))
                    ->modalWidth('2xl')
                    ->slideOver()
                    ->fillForm(fn (SalaryComponent $record) => $record->only([
                        'code', 'name', 'type', 'category',
                        'is_taxable', 'is_bpjs_tk_base', 'is_bpjs_kes_base', 'is_thr_base',
                        'calculation_type', 'default_amount', 'formula',
                        'is_active', 'sort_order', 'description',
                    ]))
                    ->form(fn (Schema $form) => $this->form($form)) // reuse schema
                    ->action(function (SalaryComponent $record, array $data) {
                        $record->update($data);
                        Notification::make()
                            ->title(__('salary-components.notifications.update_success'))
                            ->success()
                            ->send();
                    }),

                Action::make('delete')
                    ->label(__('salary-components.buttons.delete'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(__('salary-components.messages.delete_salary_component'))
                    ->modalDescription(__('salary-components.messages.confirm_delete'))
                    ->action(function (SalaryComponent $record) {
                        // Cek apakah komponen sudah dipakai di pivot
                        $isUsed = DB::table('employee_salary_component_values')
                            ->where('salary_component_id', $record->id)
                            ->exists();

                        if ($isUsed) {
                            Notification::make()
                                ->title('Cannot Delete')
                                ->body(__('salary-components.notifications.component_has_been_used'))
                                ->danger()
                                ->send();
                            return;
                        }

                        $record->delete();
                        Notification::make()
                            ->title(__('salary-components.notifications.delete_success'))
                            ->success()
                            ->send();
                    }),
            ])
            ->headerActions([
                Action::make('create')
                    ->label(__('salary-components.buttons.create_new'))
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->modalHeading(__('salary-components.sections.add_salary_component'))
                    ->modalSubmitActionLabel(__('salary-components.buttons.save'))
                    ->modalWidth('2xl')
                    ->slideOver()
                    ->form(fn (Schema $form) => $this->form($form))
                    ->action(function (array $data) {
                        SalaryComponent::create($data);
                        Notification::make()
                            ->title(__('salary-components.notifications.added_success'))
                            ->success()
                            ->send();
                    }),
            ]);
    }

    // ---------------------------------------------------------------------
    // Halaman tidak butuh form standalone, cukup table
    // ---------------------------------------------------------------------
    public function getFormActions(): array
    {
        return [];
    }

}
