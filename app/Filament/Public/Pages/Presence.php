<?php

namespace App\Filament\Public\Pages;

use App\Models\Agenda;
use App\Models\Presence as PresenceModel;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class Presence extends Page
{
    protected static string $view = 'filament.public.pages.presence';

    public $agenda_id;
    public $type;
    public $identity;
    public $name;

    public function getTitle(): string|Htmlable
    {
        return 'Formulir Presensi';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('agenda_id')
                    ->label('Agenda')
                    ->options(Agenda::all()->pluck('name', 'agenda_id'))
                    ->placeholder('Silakan pilih agenda')
                    ->preload()
                    ->searchable()
                    ->native(false)
                    ->columnSpanFull()
                    ->required(),
                Select::make('type')
                    ->label('Peran')
                    ->options([
                        'student' => 'Dinkes/UPTD',
                        'lecturer' => 'Tamu',
                    ])
                    ->placeholder('Silakan pilih peran')
                    ->native(false)
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('identity')
                    ->label('NIP/NIK')
                    ->autocomplete(false)
                    ->placeholder('Silakan masukkan NIP/NIK')
                    ->columnSpanFull()
                    ->numeric()
                    ->required(),
                TextInput::make('name')
                    ->autocomplete(false)
                    ->placeholder('Silakan masukkan nama')
                    ->columnSpanFull()
                    ->required()
                    ->extraAttributes(['class' => 'mb-4']) // Tambah jarak bawah
            ]);
    }

    public function submit(): void
    {
        $this->validate();

        $agenda_id = $this->agenda_id;
        $type = $this->type;
        $identity = $this->identity;
        $name = $this->name;

        if ($type == 'student') {
            try {
                $check = PresenceModel::where('agenda_id', $agenda_id)
                    ->where('nip', $identity)
                    ->first();

                if ($check) {
                    Notification::make()
                        ->title('Attendance Failed')
                        ->danger()
                        ->body("Presensi untuk Dinkes/UPTD {$name} (NIP: {$identity}) sudah disimpan.")
                        ->send();
                    return;
                }

                PresenceModel::create([
                    'agenda_id' => $agenda_id,
                    'nip' => $identity,
                    'name' => $name,
                ]);

                Notification::make()
                    ->title('Attendance Recorded')
                    ->success()
                    ->body("Presensi untuk Dinkes/UPTD {$name} (NIP: {$identity}) sukses disimpan.")
                    ->send();
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Attendance Error')
                    ->danger()
                    ->body('Terjadi kesalahan saat menyimpan presensi. Silakan coba lagi..')
                    ->send();
            }
        } else if ($type == 'lecturer') {
            try {
                $check = PresenceModel::where('agenda_id', $agenda_id)
                    ->where('nik', $identity)
                    ->first();

                if ($check) {
                    Notification::make()
                        ->title('Attendance Failed')
                        ->danger()
                        ->body("Presensi untuk tamu {$name} (NIK: {$identity}) sudah disimpan.")
                        ->send();
                    return;
                }

                PresenceModel::create([
                    'agenda_id' => $agenda_id,
                    'nik' => $identity,
                    'name' => $name,
                ]);

                Notification::make()
                    ->title('Attendance Recorded')
                    ->success()
                    ->body("Presensi untuk tamu {$name} (NIK: {$identity}) sukses disimpan.")
                    ->send();
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Attendance Error')
                    ->danger()
                    ->body('Terjadi kesalahan saat menyimpan presensi. Silakan coba lagi..')
                    ->send();
            }
        }

        $this->reset(['agenda_id', 'type', 'identity', 'name']);
    }
}
