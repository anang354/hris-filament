<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Employee;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                Section::make('')
                    ->columnSpan(3)
                    ->schema([
                        ImageEntry::make('photo')
                            ->label(__('employees.fields.photo'))
                            ->circular()
                            ->imageWidth('100%')
                            ->imageHeight('auto')
                            ->disk('public')
                            ->visibility('public')
                            ->defaultImageUrl(url('images/user.png')),
                        TextEntry::make('full_name')
                            ->label(__('employees.fields.full_name')),
                        TextEntry::make('nip')
                            ->label(__('employees.fields.nip')),
                        TextEntry::make('department.name')
                            ->label(__('employees.fields.department_id')),
                        TextEntry::make('position.name')
                            ->label(__('employees.fields.position_id')),
                    ]),
                Section::make()
                    ->columnSpan(9)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('email')
                            ->label(__('employees.fields.email')),
                        TextEntry::make('phone')
                            ->label(__('employees.fields.phone')),
                        TextEntry::make('join_date')
                            ->date('d F Y')
                            ->label(__('employees.fields.join_date')),
                        TextEntry::make('gender')
                            ->badge()
                            ->label(__('employees.fields.gender')),
                        TextEntry::make('nik')
                            ->label(__('employees.fields.nik')),
                        TextEntry::make('religion')
                            ->label(__('employees.fields.religion')),
                        TextEntry::make('blood')
                            ->label(__('employees.fields.blood')),
                        TextEntry::make('birth_place')
                            ->label(__('employees.fields.birth_place')),
                        TextEntry::make('birth_date')
                            ->label(__('employees.fields.birth_date')),
                        TextEntry::make('last_education_level')
                            ->label(__('employees.fields.last_education_level')),
                        TextEntry::make('marital_status')
                            ->label(__('employees.fields.marital_status')),
                        TextEntry::make('ktp_address')
                            ->columnSpan(2)
                            ->label(__('employees.fields.ktp_address')),
                        TextEntry::make('current_address')
                            ->columnSpan(2)
                            ->label(__('employees.fields.current_address')),
                        TextEntry::make('mothers_name')
                            ->label(__('employees.fields.mothers_name')),
                        TextEntry::make('emergency_contact_name')
                            ->label(__('employees.fields.emergency_contact_name')),
                        TextEntry::make('emergency_contact_phone')
                            ->badge()
                            ->copyable()
                            ->label(__('employees.fields.emergency_contact_phone')),
                        TextEntry::make('emergency_contact_relation')
                            ->label(__('employees.fields.emergency_contact_relation')),
                        TextEntry::make('npwp')
                            ->label(__('employees.fields.npwp')),
                        TextEntry::make('bpjs_tk_number')
                            ->label(__('employees.fields.bpjs_tk_number')),
                        TextEntry::make('bpjs_ks_number')
                            ->label(__('employees.fields.bpjs_ks_number')),
                        TextEntry::make('bank_name')
                            ->label(__('employees.fields.bank_name')),
                        TextEntry::make('bank_account_number')
                            ->label(__('employees.fields.bank_account_number')),
                        TextEntry::make('ptkp_status')
                            ->label(__('employees.fields.ptkp_status')),
                        TextEntry::make('dependents_count')
                            ->label(__('employees.fields.dependents_count')),
                        TextEntry::make('status')
                            ->badge()
                            ->label(__('employees.fields.status')),
                        TextEntry::make('exit_date')
                            ->label(__('employees.fields.exit_date')),
                        TextEntry::make('exit_reason')
                            ->label(__('employees.fields.exit_reason')),
                    ])
            ]);
    }
}
