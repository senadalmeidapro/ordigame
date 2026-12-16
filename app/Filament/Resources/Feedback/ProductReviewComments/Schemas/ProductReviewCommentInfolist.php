<?php

namespace App\Filament\Resources\Feedback\ProductReviewComments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductReviewCommentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Commentaire')
                    ->schema([
                        TextEntry::make('body')->label('Contenu')->columnSpanFull(),
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('product_review_id')->label('Avis associé')->numeric(),
                        TextEntry::make('user_id')->label('Identifiant client')->numeric(),
                        TextEntry::make('parent_comment_id')->label('Réponse à')->numeric()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Historique')
                    ->schema([
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
