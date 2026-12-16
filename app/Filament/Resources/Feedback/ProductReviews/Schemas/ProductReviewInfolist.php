<?php

namespace App\Filament\Resources\Feedback\ProductReviews\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Avis client')
                    ->description('Le jeu évalué et le contenu laissé par le client.')
                    ->schema([
                        TextEntry::make('product.title')->label('Jeu'),
                        TextEntry::make('user_id')->label('Identifiant client')->numeric(),
                        TextEntry::make('rating')->label('Note')->numeric()->badge(),
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('body')->label('Commentaire')->placeholder('Aucun commentaire')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Publication et historique')
                    ->schema([
                        TextEntry::make('published_at')->label('Publié le')->dateTime()->placeholder('-'),
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
