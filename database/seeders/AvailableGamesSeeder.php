<?php

namespace Database\Seeders;

use App\Enums\Catalog\ProductStatus;
use App\Enums\Catalog\ProductType;
use App\Models\Catalog\Category;
use App\Models\Catalog\Genre;
use App\Models\Catalog\Platform;
use App\Models\Catalog\Product;
use App\Models\Catalog\Publisher;
use App\Models\Catalog\SystemRequirement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AvailableGamesSeeder extends Seeder
{
    /** @var array<string, Category> */
    private array $categories = [];

    /** @var array<string, Genre> */
    private array $genres = [];

    /** @var array<string, Publisher> */
    private array $publishers = [];

    /** @var array<string, list<array{name: string, parent: string|null}>> */
    private const GENRES_BY_GAME = [
        'watch-dogs' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Infiltration', 'parent' => 'Action'],
            ['name' => 'Jeu de tir à la troisième personne', 'parent' => 'Action'],
        ],
        'assassins-creed-iii-remastered' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Infiltration', 'parent' => 'Action'],
        ],
        'assassins-creed-iv-black-flag-jackdaw-edition' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Infiltration', 'parent' => 'Action'],
        ],
        'call-of-duty-black-ops-ii' => [
            ['name' => 'Jeu de tir à la première personne', 'parent' => 'Action'],
        ],
        'call-of-duty-black-ops-iii' => [
            ['name' => 'Jeu de tir à la première personne', 'parent' => 'Action'],
        ],
        'call-of-duty-modern-warfare-2-2009' => [
            ['name' => 'Jeu de tir à la première personne', 'parent' => 'Action'],
        ],
        'call-of-duty-modern-warfare-2-campaign-remastered' => [
            ['name' => 'Jeu de tir à la première personne', 'parent' => 'Action'],
        ],
        'call-of-duty-modern-warfare-3-2011' => [
            ['name' => 'Jeu de tir à la première personne', 'parent' => 'Action'],
        ],
        'grand-theft-auto-iv-the-complete-edition' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
        ],
        'grand-theft-auto-v' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
        ],
        'hollow-knight' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Metroidvania', 'parent' => 'Jeu de plateforme'],
        ],
        'hollow-knight-silksong' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Metroidvania', 'parent' => 'Jeu de plateforme'],
        ],
        'forza-horizon-3-ultimate-edition' => [
            ['name' => 'Course arcade', 'parent' => 'Jeu de course'],
            ['name' => 'Course de simulation', 'parent' => 'Jeu de course'],
        ],
        'rise-of-the-tomb-raider-20-year-celebration' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Survie', 'parent' => null],
        ],
        'shadow-of-the-tomb-raider-definitive-edition' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Infiltration', 'parent' => 'Action'],
            ['name' => 'Survie', 'parent' => null],
        ],
        'tomb-raider-definitive-edition' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Survie', 'parent' => null],
        ],
        'mario-kart-8-deluxe' => [
            ['name' => 'Course de kart', 'parent' => 'Jeu de course'],
            ['name' => 'Party game', 'parent' => null],
        ],
        'mario-kart-world' => [
            ['name' => 'Course de kart', 'parent' => 'Jeu de course'],
            ['name' => 'Party game', 'parent' => null],
        ],
        'naruto-shippuden-ultimate-ninja-storm-3-full-burst-hd' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Combat', 'parent' => 'Action'],
        ],
        'naruto-shippuden-ultimate-ninja-storm-4' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Combat', 'parent' => 'Action'],
        ],
        'naruto-x-boruto-ultimate-ninja-storm-connections' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Combat', 'parent' => 'Action'],
        ],
        'watch-dogs-2-gold-edition' => [
            ['name' => 'Action-aventure', 'parent' => 'Action'],
            ['name' => 'Infiltration', 'parent' => 'Action'],
            ['name' => 'Jeu de tir à la troisième personne', 'parent' => 'Action'],
        ],
    ];

    public function run(): void
    {
        $games = require __DIR__.'/data/available_games.php';
        $windows = Platform::firstOrCreate(['code' => 'windows'], ['name' => 'Windows']);

        foreach ($games as $game) {
            $publisher = $this->publisher($game['publisher']);
            $product = Product::firstOrNew(['slug' => $game['slug']]);
            $isNew = ! $product->exists;

            $product->fill([
                'publisher_id' => $publisher->id,
                'type' => ProductType::Game,
                'title' => $game['title'],
                'summary' => $this->summary($game),
                'description' => $this->description($game),
                'price_amount' => $game['price_xof'],
            ]);

            if ($isNew) {
                $product->status = ProductStatus::Draft;
            }

            $product->save();

            $product->categories()->syncWithoutDetaching([
                $this->category($game['category'])->id,
            ]);

            $genreIds = collect(self::GENRES_BY_GAME[$game['slug']] ?? [])
                ->map(fn (array $genre): int => $this->genre($genre['name'], $genre['parent'])->id)
                ->all();

            $product->genres()->syncWithoutDetaching($genreIds);

            $this->seedRequirements($product, $windows, 'minimum', $game['minimum_requirements'] ?? '');
            $this->seedRequirements($product, $windows, 'recommended', $game['recommended_requirements'] ?? '');
        }
    }

    private function publisher(string $name): Publisher
    {
        $name = match ($name) {
            'Microsoft Studios / Xbox Game Studios' => 'Xbox Game Studios',
            'Square Enix (original); Crystal Dynamics on current Steam listing',
            'Square Enix; Feral Interactive for some platforms' => 'Square Enix',
            'Crystal Dynamics (Microsoft Store)' => 'Crystal Dynamics',
            'BANDAI NAMCO Entertainment' => 'Bandai Namco Entertainment',
            default => $name,
        };

        return $this->publishers[$name] ??= Publisher::firstOrCreate(['name' => $name]);
    }

    private function category(string $name): Category
    {
        $slug = 'catalogue-'.Str::slug($name);

        if (isset($this->categories[$slug])) {
            return $this->categories[$slug];
        }

        $parent = Category::firstOrCreate(
            ['slug' => 'catalogue-jeux'],
            ['name' => 'Collections et genres', 'parent_id' => null],
        );

        return $this->categories[$slug] = Category::firstOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'parent_id' => $parent->id],
        );
    }

    private function genre(string $name, ?string $parentName): Genre
    {
        $slug = Str::slug($name);

        if (isset($this->genres[$slug])) {
            return $this->genres[$slug];
        }

        $parent = $parentName
            ? Genre::firstOrCreate(
                ['slug' => Str::slug($parentName)],
                ['name' => $parentName, 'parent_id' => null],
            )
            : null;

        return $this->genres[$slug] = Genre::firstOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'parent_id' => $parent?->id],
        );
    }

    /** @param array<string, mixed> $game */
    private function summary(array $game): string
    {
        return Str::limit(implode(' · ', array_filter([
            $game['genre'] ?? null,
            $game['play_modes'] ?? null,
            isset($game['release']) ? 'Sortie : '.$game['release'] : null,
        ])), 500, '');
    }

    /** @param array<string, mixed> $game */
    private function description(array $game): string
    {
        $escape = fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $paragraph = fn (string $label, ?string $value): ?string => filled($value)
            ? '<p><strong>'.$escape($label).' :</strong> '.$escape($value).'</p>'
            : null;
        $parts = array_filter([
            $paragraph('Date de sortie', $game['release'] ?? null),
            $paragraph('Développeur', $game['developer'] ?? null),
            $paragraph('Éditeur', $game['publisher'] ?? null),
            $paragraph('Genres', $game['genre'] ?? null),
            $paragraph('Modes de jeu', $game['play_modes'] ?? null),
            filled($game['synopsis'] ?? null)
                ? '<h3>Résumé (contient des spoilers)</h3><p>'.nl2br($escape($game['synopsis'])).'</p>'
                : null,
            $paragraph('Configuration minimale', $game['minimum_requirements'] ?? null),
            $paragraph('Configuration recommandée', $game['recommended_requirements'] ?? null),
            $this->officialLink($game['officialUrl'] ?? null, $game['officialLabel'] ?? null, $escape),
        ]);

        return implode("\n", $parts);
    }

    private function officialLink(?string $url, ?string $label, callable $escape): ?string
    {
        if (! filled($url) || ! filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
            return null;
        }

        return '<p><a href="'.$escape($url).'" target="_blank" rel="noopener noreferrer">'
            .$escape($label ?: 'Source officielle').'</a></p>';
    }

    private function seedRequirements(Product $product, Platform $platform, string $tier, string $text): void
    {
        if (blank($text)) {
            return;
        }

        // Keep editorial/source notes out of the structured fields. The complete
        // requirement text is already retained in the product description.
        $text = preg_split('/\s*>\s*Requirements above\b/i', $text, 2)[0] ?? $text;
        $segments = preg_split('/\s*(?:;|,|\.(?!\d))\s*/u', $text) ?: [];
        $findSegment = static function (string $pattern) use ($segments): ?string {
            foreach ($segments as $segment) {
                $segment = trim($segment);

                if ($segment !== '' && preg_match($pattern, $segment) === 1) {
                    return Str::limit($segment, 255, '');
                }
            }

            return null;
        };

        $ram = null;
        if (preg_match('/\b\d+(?:[.,]\d+)?\s*GB\s*(?:RAM|memory)\b/i', $text, $matches) === 1) {
            $ram = $matches[0];
        }

        $storage = null;
        if (preg_match('/\b\d+(?:[.,]\d+)?\s*(?:GB|GiB|TB)\s+(?:available\s+)?(?:storage|space)\b/i', $text, $matches) === 1) {
            $storage = $matches[0];
        }

        $attributes = [
            // OS versions must be an explicit requirement segment. This avoids
            // mistaking a note like "modern Windows compatibility" for a spec.
            'os_version' => $findSegment('/^Windows\b/i'),
            'cpu' => $findSegment('/\b(?:Intel|AMD|Ryzen|Athlon|FX-\d|Core\s+i[3579]|Xeon|dual-core|quad-core|four-core|eight-core|Pentium|Phenom)\b/i'),
            'ram' => $ram,
            'gpu' => $findSegment('/\b(?:GeForce|GTX|RTX|Radeon|RX\s?\d|Vega|Intel\s+(?:HD|UHD|Iris|Arc)|video card)\b/i'),
            'storage' => $storage,
        ];
        $attributes = array_filter($attributes, static fn (?string $value): bool => $value !== null);

        if ($attributes === []) {
            return;
        }

        SystemRequirement::updateOrCreate(
            [
                'product_id' => $product->id,
                'platform_id' => $platform->id,
                'tier' => $tier,
            ],
            $attributes,
        );
    }
}
