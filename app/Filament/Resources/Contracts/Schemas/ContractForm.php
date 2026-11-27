<?php

namespace App\Filament\Resources\Contracts\Schemas;


use App\Models\Contract;
use App\Models\ContractSetting;
use App\Models\Employee;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;

class ContractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make(__('contracts.sections.contract_info'))
                            ->schema([
                                TextInput::make('contract_number')
                                    ->label(__('contracts.fields.contract_number'))
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50)
                                    ->default(fn (): string => Contract::generateContractNumber())
                                    ->helperText(__('contracts.notes.contract_number_info')),

                                Select::make('employee_id')
                                    ->label(__('contracts.fields.employee_id'))
                                    ->relationship('employee', 'full_name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live() // Wajib live agar reactive ke section snapshot & hidden fields
                                    ->afterStateUpdated(function (Set $set, $state): void {
                                        $set('department_id', null);
                                        $set('position_id', null);
                                        $set('previous_contract_id', null);
                                        $set('same_salary', false);

                                        foreach (['basic_salary', 'allowance_position', 'allowance_language', 'allowance_transport', 'unfix_allowance', 'total_fixed'] as $field) {
                                            $set("salary.{$field}", 0);
                                        }

                                        if (!$state) {
                                            return;
                                        }

                                        // Ambil data employee beserta department dan position-nya
                                        $employee = Employee::find($state);
                                        if ($employee) {
                                            $set('department_id', $employee->department_id);
                                            $set('position_id', $employee->position_id);
                                        }
                                    }),

                                // Hidden fields untuk menyimpan snapshot departemen & posisi saat kontrak dibuat
                                Hidden::make('department_id'),
                                Hidden::make('position_id'),
                                Hidden::make('previous_contract_id')
                                    ->live(),

                                Select::make('type')
                                    ->label(__('contracts.fields.type'))
                                    ->options(\App\Enums\ContractType::class)
                                    ->required()
                                    ->native(false),

                                Select::make('status')
                                    ->label(__('contracts.fields.status'))
                                    ->options(\App\Enums\ContractStatus::class)
                                    ->default('active')
                                    ->required()
                                    ->native(false),

                                DatePicker::make('start_date')
                                    ->label(__('contracts.fields.start_date'))
                                    ->default(now())
                                    ->required(),

                                DatePicker::make('end_date')
                                    ->label(__('contracts.fields.end_date'))
                                    ->helperText(__('contracts.notes.end_date_info')),

                                DatePicker::make('signed_date')
                                    ->label(__('contracts.fields.signed_date'))
                                    ->default(now()),
                                TextInput::make('notes')
                                    ->label(__('contracts.fields.notes')),
                            ])->columns(2),

                        
                    ])->columnSpan(['lg' => 7]),

                // ==========================================
                // SECTION 2 & 3: Snapshot Kontrak & Gaji (Kanan)
                // ==========================================
                Group::make()
                    ->schema([
                        // SECTION 2: Snapshot Kontrak Terakhir (Dinamis berdasarkan Karyawan)
                        Section::make('')
                            ->visibleOn('create')
                            ->schema([
                                Placeholder::make('last_contract_info')
                                    ->label(__('contracts.sections.last_contract_info'))
                                    ->content(function (Get $get, Set $set) {
                                        $employeeId = $get('employee_id');
                                        if (!$employeeId) {
                                            return __('contracts.notes.select_employee_first');
                                        }

                                        // Cari kontrak terakhir milik karyawan tersebut
                                        $lastContract = Contract::where('employee_id', $employeeId)
                                            ->with('salary')
                                            ->latest('start_date')
                                            ->first();

                                        if (!$lastContract) {
                                            // Set previous_contract_id null jika tidak ada
                                            $set('previous_contract_id', null);
                                            return __('contracts.notes.previous_contract_unavailable');
                                        }

                                        // Set otomatis previous_contract_id untuk referensi perpanjangan
                                        $set('previous_contract_id', $lastContract->id);

                                        $start = Carbon::parse($lastContract->start_date)->format('d M Y');
                                        $end = $lastContract->end_date ? Carbon::parse($lastContract->end_date)->format('d M Y') : 'Permanent';
                                        $status = $lastContract->status;
                                        
                                        $salary = $lastContract->salary;
                                        $basic = $salary ? number_format($salary->basic_salary, 0, ',', '.') : 0;
                                        $pos = $salary ? number_format($salary->allowance_position, 0, ',', '.') : 0;
                                        $lang = $salary ? number_format($salary->allowance_language, 0, ',', '.') : 0;
                                        $trans = $salary ? number_format($salary->allowance_transport, 0, ',', '.') : 0;
                                        $unf = $salary ? number_format($salary->unfix_allowance, 0, ',', '.') : 0;
                                        $total = $salary ? number_format($salary->total_fixed, 0, ',', '.') : 0;

                                        return new HtmlString("
                                            <div class='grid grid-cols-2 gap-4 text-sm'>
                                                
                                                <div class='col-span-2 space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Masa Kontrak:</p>
                                                    <p class='font-medium text-gray-900 dark:text-white'>
                                                        {$start} - {$end} &nbsp; <span class='text-primary-600 dark:text-white rounded p-1 ml-2 bg-primary-600/30 border border-primary-800 text-xs'>{$status->getLabel()}</span>
                                                    </p>
                                                </div>
                                                <div class='col-span-2 border-t pt-2 mt-2 dark:border-gray-700'>
                                                    <p class='text-xs font-bold uppercase text-primary-600 dark:text-primary-400 mb-2'>Rincian Gaji</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Gaji Pokok:</p>
                                                    <p class='font-bold text-gray-900 dark:text-white'>" . $basic . "</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Tunjangan Jabatan:</p>
                                                    <p class='font-bold text-gray-900 dark:text-white'>" . $pos . "</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Tunjangan Keahlian:</p>
                                                    <p class='font-bold text-gray-900 dark:text-white'>" . $lang . "</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Tunjangan Transportasi:</p>
                                                    <p class='font-bold text-gray-900 dark:text-white'>" . $trans . "</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Tunjangan Lainnya:</p>
                                                    <p class='font-bold text-gray-900 dark:text-white'>" . $unf . "</p>
                                                </div>
                                                <div class='space-y-1'>
                                                    <p class='text-gray-500 dark:text-gray-400'>Total Gaji:</p>
                                                    <p class='font-bold text-success-600 dark:text-success-400'>" . $total . "</p>
                                                </div>
                                            </div>
                                        ");
                                    }),
                            ]),

                        // SECTION 3: Komponen Gaji Kontrak (Dibawah Snapshot)
                        Checkbox::make('same_salary')
                            ->columnSpanFull()
                            ->label(__('contracts.notes.same_previous_salary'))
                            ->dehydrated(false)
                            ->visibleOn('create')
                            // ->visible(fn (Get $get, string $operation): bool => $operation === 'create' && filled($get('previous_contract_id')))
                            ->live()
                            ->afterStateUpdated(function (?bool $state, Set $set, Get $get): void {
                                $salary = null;

                                if ($state && $get('previous_contract_id')) {
                                    $previousContract = Contract::query()
                                        ->where('employee_id', $get('employee_id'))
                                        ->with('salary')
                                        ->find($get('previous_contract_id'));

                                    $salary = $previousContract?->salary;
                                }

                                foreach (['basic_salary', 'allowance_position', 'allowance_language', 'allowance_transport', 'unfix_allowance', 'total_fixed'] as $field) {
                                    $set("salary.{$field}", $salary?->{$field} ?? 0);
                                }
                            }),
                        Section::make(__('contracts.sections.salary_components'))
                            ->relationship('salary')
                            ->schema([
                                TextInput::make('basic_salary')
                                    ->label(__('contracts.fields.basic_salary'))
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $salary = $state;
                                        $unfix_allowance = $get('unfix_allowance');
                                        $allowance_transport = $get('allowance_transport');
                                        $allowance_position = $get('allowance_position');
                                        $allowance_language = $get('allowance_language');
                                        $total = $salary  + $allowance_language + $allowance_position + $unfix_allowance + $allowance_transport;
                                        $set('total_fixed', $total);
                                    })
                                    ->numeric()
                                    ->required(),
                                TextInput::make('allowance_language')
                                    ->label(__('contracts.fields.allowance_language'))
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $unfix_allowance = $get('unfix_allowance');
                                        $allowance_position = $get('allowance_position');
                                        $allowance_language = $get('allowance_language');
                                        $allowance_transport = $get('allowance_transport');
                                        $salary = $get('basic_salary');
                                        $total = $salary  + $allowance_language + $allowance_position + $unfix_allowance + $allowance_transport;
                                        $set('total_fixed', $total);
                                    })
                                    ->numeric()
                                    ->required(),
                                TextInput::make('allowance_position')
                                    ->label(__('contracts.fields.allowance_position'))
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $unfix_allowance = $get('unfix_allowance');
                                        $allowance_position = $get('allowance_position');
                                        $allowance_language = $get('allowance_language');
                                        $allowance_transport = $get('allowance_transport');
                                        $salary = $get('basic_salary');
                                        $total = $salary  + $allowance_language + $allowance_position + $unfix_allowance + $allowance_transport;
                                        $set('total_fixed', $total);
                                    })
                                    ->numeric()
                                    ->required(),
                                TextInput::make('allowance_transport')
                                    ->label(__('contracts.fields.allowance_transport'))
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        
                                        $unfix_allowance = $get('unfix_allowance');
                                        $allowance_position = $get('allowance_position');
                                        $allowance_language = $get('allowance_language');
                                        $allowance_transport = $get('allowance_transport');
                                        $salary = $get('basic_salary');
                                        $total = $salary  + $allowance_language + $allowance_position + $unfix_allowance + $allowance_transport;
                                        $set('total_fixed', $total);
                                    })
                                    ->numeric()
                                    ->required(),
                                TextInput::make('unfix_allowance')
                                    ->label(__('contracts.fields.unfix_allowance'))
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        
                                        $unfix_allowance = $get('unfix_allowance');
                                        $allowance_position = $get('allowance_position');
                                        $allowance_language = $get('allowance_language');
                                        $allowance_transport = $get('allowance_transport');
                                        $salary = $get('basic_salary');
                                        $total = $salary  + $allowance_language + $allowance_position + $unfix_allowance + $allowance_transport;
                                        $set('total_fixed', $total);
                                    })
                                    ->numeric()
                                    ->required(),
                                TextInput::make('total_fixed')
                                    ->label(__('contracts.fields.total_fixed'))
                                    ->default(0)
                                    ->columnSpanFull()
                                    ->mask(RawJs::make('$money($input)'))
                                    ->stripCharacters(',')
                                    ->readOnly()
                                    ->numeric()
                                    ->required(),
                            ])->columns(2), // Ditata 1 kolom ke bawah agar pas di sidebar kanan
                    ])->columnSpan(['lg' => 5]),
            ])->columns(12);
    }
}
