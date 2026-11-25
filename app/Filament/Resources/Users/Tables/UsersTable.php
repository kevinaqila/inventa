<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nim')
                    ->label('NIM')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('study_program')
                    ->label('Program Studi')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('phone_number')
                    ->label('WhatsApp')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin', 'superadmin' => 'Admin / TU',
                        'mahasiswa' => 'Peminjam',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'admin', 'superadmin' => 'success',
                        'mahasiswa' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Peran')
                    ->options([
                        'mahasiswa' => 'Peminjam',
                        'admin' => 'Admin / TU',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->hiddenLabel()->tooltip('Ubah Data Pengguna'),
                DeleteAction::make()
                    ->hiddenLabel()
                    ->tooltip('Hapus Pengguna')
                    ->hidden(fn (User $record): bool => $record->id === auth()->id()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
