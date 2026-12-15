<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class ContractSetting extends Page implements HasForms
{
    protected string $view = 'filament.pages.contract-setting';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return Auth::user()?->hasRole(['super_admin', 'hr_recruitment']) ?? false;
    }
    public function getTitle(): string | Htmlable
    {
        return __('contract-setting.model');
    }
    public static function getNavigationLabel(): string
    {
        return __('contract-setting.model_plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('contract-setting.navigation_group');
    }

    public ?array $data = [];
    public ?\App\Models\ContractSetting $record = null;
    public function mount(): void
    {
        $this->record = \App\Models\ContractSetting::firstOrCreate([]);
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('hr_name')
                    ->label(__('contract-setting.fields.hr_name')),
                Repeater::make('signatures')
                    ->label(__('contract-setting.fields.signatures'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('position')
                            ->label(__('employees.fields.position_id'))
                            ->required(),
                        TextInput::make('name')
                            ->label(__('employees.fields.full_name'))
                            ->required(),
                    ])
                    ->defaultItems(1),
                RichEditor::make('contract_template')
                    ->label(__('contract-setting.fields.contract_template'))
                    ->extraInputAttributes([
                        'style' => 'max-height: 600px; overflow-y: auto;'
                    ])
                    ->toolbarButtons([
                        ['undo', 'redo'],
                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript'],
                        ['h2', 'h3', 'h4', 'h5', 'paragraph'],
                        ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                        ['bulletList', 'orderedList'],
                        ['table', 'clearFormatting'],
                    ])
                    ->floatingToolbars([
                        'paragraph' => [
                            'bold',
                            'italic',
                            'underline',
                            'alignStart',
                            'alignCenter',
                            'alignEnd',
                            'alignJustify',
                            'bulletList',
                            'orderedList',
                        ],

                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('contract-setting.buttons.save_setting'))
                ->button()
                ->action('save'),
            Action::make('review')
                ->label(__('contracts.buttons.preview'))
                ->color('warning')
                ->icon('heroicon-o-document-magnifying-glass')
                ->url(fn() => \App\Models\WebsiteSetting::first()->select('logo')->exists() ? route('contract-settings-preview') : null)
                ->openUrlInNewTab()
                ->button(),
        ];
    }
    public function save(): void
    {
        try {
            $data = $this->form->getState();
            $this->record->update($data);
        } catch (Halt $e) {
            return;
        }
        Notification::make()
            ->success()
            ->title('Successfully saved changes')
            ->send();
    }
}
