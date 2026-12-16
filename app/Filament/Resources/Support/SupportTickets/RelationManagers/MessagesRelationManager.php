<?php

namespace App\Filament\Resources\Support\SupportTickets\RelationManagers;

use App\Mail\SupportTicketReplyMail;
use App\Models\Support\SupportMessage;
use App\Services\Mail\MailDeliveryException;
use App\Services\Mail\MailDeliveryService;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    protected static ?string $title = 'Fil des messages';

    protected static ?string $label = 'message';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('author_id')->default(fn () => auth('admin')->id()),
            Textarea::make('body')->label('Message')->required()->rows(5)->columnSpanFull(),
            Toggle::make('is_internal')->label('Note interne')->default(false),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at')
            ->columns([
                TextColumn::make('author.display_name')->label('Auteur')->placeholder('Système'),
                TextColumn::make('body')->label('Message')->wrap()->limit(240),
                TextColumn::make('is_internal')->label('Interne')->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Oui' : 'Client visible'),
                TextColumn::make('created_at')->label('Envoyé le')->dateTime()->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Répondre ou ajouter une note')
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'author_id' => auth('admin')->id()])
                    ->after(function (SupportMessage $record): void {
                        if ($record->is_internal) {
                            return;
                        }

                        $record->loadMissing('ticket.user');
                        $recipient = $record->ticket?->user?->email;

                        if (blank($recipient)) {
                            return;
                        }

                        try {
                            app(MailDeliveryService::class)->send(
                                $recipient,
                                'support_ticket_reply',
                                new SupportTicketReplyMail($record),
                            );
                        } catch (MailDeliveryException) {
                            Notification::make()
                                ->title('Réponse enregistrée, courriel non envoyé')
                                ->body('Le message est enregistré. Consultez le journal des courriels pour corriger l’envoi.')
                                ->warning()
                                ->send();
                        }
                    }),
            ]);
    }

    public function isReadOnly(): bool
    {
        return auth('admin')->user()?->can('tickets.handle') !== true;
    }
}
