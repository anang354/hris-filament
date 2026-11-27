<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Employee')
                    ->columnSpanFull()
                    ->schema([
                        Tab::make(__('employees.create_sections.personal_information'))
                            ->columns(12)
                            ->icon('heroicon-o-user')
                            ->schema([
                                Section::make('')
                                    ->columnSpan(9)
                                    ->columns(6)
                                    ->schema([
                                    TextInput::make('full_name')
                                        ->label(__('employees.fields.full_name'))
                                        ->columnSpan(2)
                                        ->required(),
                                    TextInput::make('nik')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.nik'))
                                        ->required(),
                                    Radio::make('gender')
                                        ->label(__('employees.fields.gender'))
                                        ->inline()
                                        ->options(\App\Enums\Gender::class)
                                        ->columnSpan(2)
                                        ->required(),
                                    TextInput::make('email')
                                        ->label(__('employees.fields.email'))
                                        ->prefixIcon('heroicon-o-envelope')
                                        ->email()
                                        ->columnSpan(2)
                                        ->required(),
                                    TextInput::make('phone')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.phone'))
                                        ->prefixIcon('heroicon-o-phone')
                                        ->type('number')
                                        ->required(),
                                    Select::make('religion')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.religion'))
                                        ->prefixIcon('heroicon-o-moon')
                                        ->native(false)
                                        ->options(\App\Enums\Religion::class)
                                        ->required(),
                                    TextInput::make('ktp_address')
                                        ->label(__('employees.fields.ktp_address'))
                                        ->prefixIcon('heroicon-o-home')
                                        ->columnSpan(3)
                                        ->required(),
                                    TextInput::make('current_address')
                                        ->label(__('employees.fields.current_address'))
                                        ->prefixIcon('heroicon-o-map-pin')
                                        ->columnSpan(3)
                                        ->required(),
                                    TextInput::make('birth_place')
                                        ->label(__('employees.fields.birth_place'))
                                        ->columnSpan(2)
                                        ->required(),
                                    DatePicker::make('birth_date')
                                        ->label(__('employees.fields.birth_date'))
                                        ->prefixIcon('heroicon-o-calendar-days')
                                        ->native(false)
                                        ->columnSpan(2)
                                        ->required(),
                                    TextInput::make('mothers_name')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.mothers_name')),
                                    TextInput::make('emergency_contact_name')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.emergency_contact_name')),
                                    TextInput::make('emergency_contact_phone')
                                        ->columnSpan(2)
                                        ->prefixIcon('heroicon-o-phone')
                                        ->type('number')
                                        ->label(__('employees.fields.emergency_contact_phone')),
                                    TextInput::make('emergency_contact_relation')
                                        ->columnSpan(2)
                                        ->label(__('employees.fields.emergency_contact_relation')),
                                    ]),
                                Section::make()
                                    ->columnSpan(3)
                                    ->schema([
                                        Select::make('last_education_level')
                                            ->columnSpan(2)
                                            ->required()
                                            ->native(false)
                                            ->options(\App\Enums\EducationLevel::class)
                                            ->label(__('employees.fields.last_education_level')),
                                        Select::make('blood')
                                            ->columnSpan(2)
                                            ->options(Employee::BLOOD_GROUP)
                                            ->native(false)
                                            ->prefixIcon('heroicon-o-beaker')
                                            ->label(__('employees.fields.blood')),
                                        Select::make('marital_status')
                                            ->options(\App\Enums\MaritalStatus::class)
                                            ->columnSpan(2)
                                            ->native(false)
                                            ->label(__('employees.fields.marital_status')),
                                        FileUpload::make('photo')
                                            ->columnSpanFull()
                                            ->disk('public')
                                            ->directory('employee')
                                            ->imageEditor()
                                            ->imageEditorAspectRatioOptions([
                                                '3:4',
                                                '1:1',
                                            ])
                                            ->preserveFilenames(false)
                                            ->label(__('employees.fields.photo')),
                                        ])
                            ]),
                        Tab::make(__('employees.create_sections.company_information'))
                            ->columns(12)
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Select::make('department_id')
                                    ->native(false)
                                    ->columnSpan(4)
                                    ->label(__('employees.fields.department_id'))
                                    ->relationship('department', 'name')
                                    ->getOptionLabelFromRecordUsing(fn(\App\Models\Department $record) => "{$record->name}-{$record->code}")
                                    ->live()
                                    ->afterStateUpdated(fn($state, callable $set, callable $get) => static::updateNip($set, $get))
                                    ->required(),
                                Select::make('position_id')
                                    ->native(false)
                                    ->columnSpan(4)
                                    ->label(__('employees.fields.position_id'))
                                    ->relationship('position', 'name')
                                    ->getOptionLabelFromRecordUsing(fn(\App\Models\Position $record) => "{$record->name}-{$record->code}")
                                    ->live()
                                    ->afterStateUpdated(fn($state, callable $set, callable $get) => static::updateNip($set, $get))
                                    ->required(),
                                TextInput::make('nip')
                                    ->columnSpan(4)
                                    ->label(__('employees.fields.nip'))
                                    ->readOnlyOn('create')
                                    ->required()
                                    ->live(),
                                DatePicker::make('join_date')
                                    ->label(__('employees.fields.join_date'))
                                    ->prefixIcon('heroicon-o-calendar-days')
                                    ->native(false)
                                    ->columnSpan(3)
                                    ->required(),
                                Select::make('status')
                                    ->columnSpan(3)
                                    ->options(\App\Enums\EmployeeStatus::class)
                                    ->required()
                                    ->native(false)
                                    ->default('active')
                                    ->label(__('employees.fields.status')),
                                DatePicker::make('exit_date')
                                    ->columnSpan(3)
                                    ->visibleOn('edit')
                                    ->label(__('employees.fields.exit_date')),
                                TextInput::make('exit_reason')
                                    ->columnSpan(3)
                                    ->visibleOn('edit')
                                    ->label(__('employees.fields.exit_reason')),
                            ]),
                        Tab::make(__('employees.create_sections.others_information'))
                            ->icon('heroicon-o-document')
                            ->columns(12)
                            ->schema([
                                TextInput::make('npwp')
                                    ->columnSpan(4)
                                    ->label(__('employees.fields.npwp')),
                                TextInput::make('bpjs_tk_number')
                                    ->columnSpan(4)
                                    ->type('number')
                                    ->label(__('employees.fields.bpjs_tk_number')),
                                TextInput::make('bpjs_ks_number')
                                    ->columnSpan(4)
                                    ->type('number')
                                    ->label(__('employees.fields.bpjs_ks_number')),
                                TextInput::make('bank_name')
                                    ->columnSpan(3)
                                    ->label(__('employees.fields.bank_name')),
                                TextInput::make('bank_account_number')
                                    ->columnSpan(3)
                                    ->type('number')
                                    ->label(__('employees.fields.bank_account_number')),
                                Select::make('ptkp_status')
                                    ->columnSpan(3)
                                    ->required()
                                    ->native(false)
                                    ->options(Employee::PTKP_STATUS)
                                    ->label(__('employees.fields.ptkp_status')),
                                TextInput::make('dependents_count')
                                    ->columnSpan(3)
                                    ->label(__('employees.fields.dependents_count'))
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                            ])
                    ]),
            ]);
    }

    protected static function updateNip(callable $set, callable $get): void
    {
        $departmentId = $get('department_id');
        $positionId = $get('position_id');

        if (!$departmentId || !$positionId) {
            return;
        }

        // Cari karyawan terakhir dengan kombinasi tersebut
        $lastNip = Employee::where('department_id', $departmentId)
            //ambil data termasuk yang soft deleted
            ->withTrashed()
            ->where('position_id', $positionId)
            ->orderByDesc('nip')
            ->value('nip');
        $dept = \App\Models\Department::where('id', $departmentId)->value('code');
        $position = \App\Models\Position::where('id', $positionId)->value('code');


        // Ambil nomor terakhir, jika ada
        $number = \Illuminate\Support\Str::afterLast($lastNip, '-');
        $nextNumber = $number
            ? str_pad((int) $number + 1, 5, '0', STR_PAD_LEFT)
            : '00001';

        $employeeNumber = "{$dept}-{$position}-{$nextNumber}";
        $set('nip', $employeeNumber);
    }
}
