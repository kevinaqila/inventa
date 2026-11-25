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
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('role')
                    ->label('Peran')
                    ->options([
                        'mahasiswa' => 'Peminjam',
                        'admin' => 'Admin / Petugas TU',
                    ])
                    ->default('mahasiswa')
                    ->required(),
                TextInput::make('nim')
                    ->label('NIM')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('study_program')
                    ->label('Program Studi')
                    ->placeholder('S1 Sistem Informasi')
                    ->maxLength(255),
                TextInput::make('phone_number')
                    ->label('Nomor WhatsApp')
                    ->placeholder('08xxxxxxxxxx')
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->minLength(8)
                    ->maxLength(255)
                    ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.')
                    ->columnSpanFull(),
            ]);
    }
}
