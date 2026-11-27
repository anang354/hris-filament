<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('users.fields.name'))
                    ->required(),
                TextInput::make('email')
                    ->label(__('users.fields.email'))
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label(__('users.fields.password'))
                    ->visibleOn('create')
                    ->password()
                    ->required(),
                Select::make('roles')
                    ->relationship('roles', 'name') // Menghubungkan ke relasi roles, menampilkan kolom 'name'
                    ->multiple()                     // Izinkan user memiliki banyak role
                    ->preload()                      // Memuat semua opsi role saat form dibuka
                    ->searchable()                   // Izinkan pencarian role
                    ->label('Roles'),                // Label field
            ]);
    }
}
