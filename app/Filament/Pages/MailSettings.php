<?php

namespace App\Filament\Pages;

use App\Mail\MailConfigurationTestMail;
use App\Services\Mail\MailDeliveryException;
use App\Services\Mail\MailDeliveryService;
use App\Services\Mail\MailSettingsManager;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MailSettings extends Page
{
    public ?array $data = [];

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu et communication';

    protected static ?string $navigationLabel = 'Configuration des courriels';

    protected static ?string $title = 'Configuration des courriels';

    protected static ?int $navigationSort = 30;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected string $view = 'filament.pages.mail-settings';

    public function mount(MailSettingsManager $settings): void
    {
        $this->form->fill([
            ...$settings->formState(),
            'test_recipient' => auth('admin')->user()?->email ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Serveur SMTP')
                    ->description('Les identifiants sont chiffrés en base. Le mot de passe n’est jamais réaffiché.')
                    ->schema([
                        Toggle::make('enabled')
                            ->label('Activer l’envoi de courriels')
                            ->live(),
                        Placeholder::make('smtp_password_configured')
                            ->label('Mot de passe enregistré')
                            ->content(fn ($state): string => $state ? 'Un mot de passe est enregistré.' : 'Aucun mot de passe enregistré.'),
                        TextInput::make('host')
                            ->label('Serveur SMTP')
                            ->placeholder('smtp.exemple.com')
                            ->required(fn ($get): bool => (bool) $get('enabled'))
                            ->maxLength(255),
                        TextInput::make('port')
                            ->label('Port')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(65535)
                            ->required(fn ($get): bool => (bool) $get('enabled')),
                        Select::make('encryption')
                            ->label('Chiffrement')
                            ->options([
                                'starttls' => 'STARTTLS (recommandé, port 587)',
                                'ssl' => 'SSL/TLS (port 465)',
                                'none' => 'Aucun chiffrement',
                            ])
                            ->required()
                            ->default('starttls'),
                        TextInput::make('username')
                            ->label('Identifiant SMTP')
                            ->autocomplete('username')
                            ->maxLength(255),
                        TextInput::make('smtp_password')
                            ->label('Mot de passe ou clé SMTP')
                            ->password()
                            ->revealable()
                            ->autocomplete('new-password')
                            ->dehydrated()
                            ->required(fn ($get): bool => (bool) $get('enabled')
                                && filled($get('username'))
                                && ! (bool) $get('smtp_password_configured'))
                            ->placeholder('Laisser vide pour conserver le secret actuel'),
                    ])
                    ->columns(2),
                Section::make('Expéditeur et réception')
                    ->description('Les messages du formulaire de contact sont envoyés à cette adresse de réception.')
                    ->schema([
                        TextInput::make('from_name')
                            ->label('Nom de l’expéditeur')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('from_address')
                            ->label('Adresse d’expédition vérifiée')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('support_address')
                            ->label('Adresse de réception du support')
                            ->email()
                            ->required(fn ($get): bool => (bool) $get('enabled'))
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Courriel de test')
                    ->schema([
                        TextInput::make('test_recipient')
                            ->label('Envoyer le test à')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public function save(MailSettingsManager $settings): void
    {
        $data = $this->form->getState();
        $settings->save($data);
        Mail::purge();

        Notification::make()
            ->title('Configuration enregistrée')
            ->body('Les prochains courriels utiliseront ce serveur SMTP.')
            ->success()
            ->send();

        $this->form->fill([
            ...$settings->formState(),
            'test_recipient' => $data['test_recipient'] ?? auth('admin')->user()?->email ?? '',
        ]);
    }

    public function sendTest(MailSettingsManager $settings, MailDeliveryService $delivery): void
    {
        $data = $this->form->getState();
        $recipient = (string) ($data['test_recipient'] ?? '');
        $settings->save($data);
        $settings->apply();
        Mail::purge();

        if (! $settings->isConfigured()) {
            Notification::make()
                ->title('Configuration incomplète')
                ->body('Activez l’envoi et renseignez le serveur SMTP, l’expéditeur et l’adresse du support.')
                ->warning()
                ->send();

            $this->form->fill([
                ...$settings->formState(),
                'test_recipient' => $recipient,
            ]);

            return;
        }

        try {
            $delivery->send($recipient, 'configuration_test', new MailConfigurationTestMail);

            Notification::make()
                ->title('Courriel de test envoyé')
                ->body('Vérifiez la boîte de réception de '.$recipient.'.')
                ->success()
                ->send();
        } catch (MailDeliveryException) {
            Notification::make()
                ->title('Envoi du test impossible')
                ->body('Consultez le journal des courriels pour voir le détail de l’erreur.')
                ->danger()
                ->send();
        } catch (Throwable) {
            Notification::make()
                ->title('Envoi du test impossible')
                ->body('Vérifiez les valeurs du formulaire et réessayez.')
                ->danger()
                ->send();
        }

        $this->form->fill([
            ...$settings->formState(),
            'test_recipient' => $recipient,
        ]);
    }

    public static function canAccess(): bool
    {
        return auth('admin')->user()?->can('settings.manage') === true;
    }
}
