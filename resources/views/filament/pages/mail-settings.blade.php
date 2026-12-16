<x-filament-panels::page>
    <div class="space-y-6">
        <div class="rounded-xl border border-primary-200 bg-primary-50 p-4 text-sm text-primary-950 dark:border-primary-900 dark:bg-primary-950/30 dark:text-primary-100">
            Configurez le serveur une seule fois. Les courriels de contact, les réponses du support et les messages automatiques de Laravel utiliseront ensuite cette configuration.
        </div>

        {{ $this->form }}

        <div class="flex flex-wrap items-center gap-3">
            <x-filament::button wire:click="save" icon="heroicon-o-check">
                Enregistrer la configuration
            </x-filament::button>

            <x-filament::button wire:click="sendTest" color="gray" icon="heroicon-o-paper-airplane">
                Enregistrer et envoyer un test
            </x-filament::button>

            <a class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-400"
                href="{{ \App\Filament\Resources\Platform\MailLogs\MailLogResource::getUrl('index') }}">
                Consulter le journal des courriels
            </a>
        </div>
    </div>
</x-filament-panels::page>
