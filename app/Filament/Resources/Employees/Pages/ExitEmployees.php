<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Models\Employee;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class ExitEmployees extends Page implements HasForms
{
    protected static string $resource = EmployeeResource::class;
    use InteractsWithForms;

    protected string $view = 'filament.resources.employees.pages.exit-employees';

    public function getTitle(): string | Htmlable
    {
        return __('employees.exit_page.page_name');
    }

    public ?array $data = [];
    public function mount(): void
    {
        $this->form->fill();
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('exit_list')
                    ->label(__('employees.exit_page.list_employee'))
                    ->schema([
                        Select::make('employee_id')
                            ->label(__('employees.fields.full_name'))
                            ->options(Employee::where('status', 'active')->pluck('full_name', 'id'))
                            ->searchable()
                            ->required()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                        DatePicker::make('exit_date')
                            ->native(false)
                            ->label(__('employees.fields.exit_date'))
                            ->required()
                            ->default(now()),
                        Select::make('status')
                            ->native(false)
                            ->required()
                            ->options(\App\Enums\EmployeeStatus::class),
                        TextInput::make('exit_reason')
                            ->label(__('employees.fields.exit_reason')),
                    ])
                    ->columns(4)
                    ->addActionLabel(__('employees.exit_page.add_employee'))
                    ->reorderable(false)
            ])
            ->statePath('data')
            ->model(Employee::class);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('employees.exit_page.process_now'))
                ->submit('save')
                ->color('danger'),
        ];
    }

    public function save(): void
    {
        $input = $this->form->getState()['exit_list'];
        $count = 0;

        foreach ($input as $item) {
            $count++;
            Employee::where('id', $item['employee_id'])->update([
                'exit_date' => $item['exit_date'],
                'exit_reason' => $item['exit_reason'],
                'status' => $item['status'],
            ]);
        }

        Notification::make()
            ->title($count . __('employees.exit_page.success_notification'))
            ->success()
            ->send();

        $this->form->fill(); // Reset form
    }
}
