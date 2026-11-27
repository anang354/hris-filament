<?php

namespace App\Filament\Pages;

use App\Enums\Timezone;
use App\Enums\WeekStartDay;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class WebsiteSetting extends Page implements HasForms
{
    protected string $view = 'filament.pages.website-setting';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAsiaAustralia;
    use InteractsWithForms;
    public static function canAccess(): bool
    {
        // Cek apakah user memiliki role 'super_admin'
        return Auth::user()?->hasRole('super_admin') ?? false;
    }
    public function getTitle(): string | Htmlable
    {
        return __('web-setup.model');
    }
    public static function getNavigationLabel(): string
    {
        return __('web-setup.model_plural');
    }
    public static function getModelLabel(): string
    {
        return __('web-setup.model');
    }
    public static function getPluralModelLabel(): string
    {
        return __('web-setup.model_plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('web-setup.navigation_group');
    }


    public ?array $data = [];
    public ?\App\Models\WebsiteSetting $record = null;
    public function mount(): void
    {
        $this->record = \App\Models\WebsiteSetting::firstOrCreate([]);
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'sm' => 1,
                    'md' => 2
                ])->schema([
                    TextInput::make('company_name')
                        ->prefixIcon(Heroicon::HomeModern)
                        ->label(__('web-setup.fields.company_name')),
                    TextInput::make('company_address')
                        ->prefixIcon(Heroicon::MapPin)
                        ->label(__('web-setup.fields.company_address')),
                    TextInput::make('company_email')
                        ->prefixIcon(Heroicon::Envelope)
                        ->label(__('web-setup.fields.company_email')),
                    TextInput::make('company_phone')
                        ->prefixIcon(Heroicon::Phone)
                        ->type('number')
                        ->label(__('web-setup.fields.company_phone')),
                    Select::make('timezone')
                        ->prefixIcon(Heroicon::Clock)
                        ->label(__('web-setup.fields.timezone'))
                        ->options(Timezone::class),
                    Select::make('week_start_day')
                        ->label(__('web-setup.fields.week_start_day'))
                        ->options(WeekStartDay::class),
                    FileUpload::make('logo')
                        ->label(__('web-setup.fields.logo'))
                        ->disk('public')
                        ->directory('site-assets')
                        ->visibility('public')
                        ->image()
                        ->maxSize(2048)
                        ->preserveFilenames(true),
                ])
            ])
            ->statePath('data');
    }
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('web-setup.buttons.save_settings'))
                ->button()
                ->action('save'),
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
