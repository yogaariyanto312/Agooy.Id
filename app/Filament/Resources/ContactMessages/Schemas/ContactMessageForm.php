<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->disabled(),
                Textarea::make('message')
                    ->disabled()
                    ->columnSpanFull(),
                Toggle::make('is_read')
                    ->label('Marked as read'),
                Section::make('Sender')
                    ->description('Recorded to tell genuine enquiries apart from a flood by one sender.')
                    ->collapsed()
                    ->columnSpanFull()
                    ->components([
                        Grid::make(1)->components([
                            TextInput::make('ip_hash')
                                ->label('Fingerprint')
                                ->disabled()
                                ->helperText('A hash of the sender IP and browser — never the IP itself. The same value on several messages means the same sender; search the list by it to find them all.'),
                            TextInput::make('user_agent')
                                ->label('Browser')
                                ->disabled(),
                        ]),
                    ]),
            ]);
    }
}
