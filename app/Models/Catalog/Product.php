<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Catalog;

use App\Enums\Catalog\ProductStatus;
use App\Enums\Catalog\ProductType;
use App\Models\Commerce\CartItem;
use App\Models\Commerce\OrderItem;
use App\Models\Commerce\WishlistItem;
use App\Models\Feedback\ProductReview;
use App\Models\Library\Licence;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Class Product
 *
 * @property int $id
 * @property int|null $publisher_id
 * @property string $type
 * @property string $title
 * @property string $slug
 * @property string|null $summary
 * @property string|null $description
 * @property int $price_amount
 * @property string $status
 * @property string|null $primary_color
 * @property string|null $secondary_color
 * @property bool $colors_are_manual
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Publisher|null $publisher
 * @property Collection|Category[] $categories
 * @property Collection|Genre[] $genres
 * @property Collection|ProductVersion[] $product_versions
 * @property Collection|SystemRequirement[] $system_requirements
 * @property Collection|ProductPriceHistory[] $product_price_histories
 * @property Collection|CartItem[] $cart_items
 * @property Collection|WishlistItem[] $wishlist_items
 * @property Collection|OrderItem[] $order_items
 * @property Collection|Licence[] $licences
 */
class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'products';

    protected $casts = [
        'publisher_id' => 'int',
        'type' => ProductType::class,
        'status' => ProductStatus::class,
        'price_amount' => 'int',
        'published_at' => 'datetime',
        'colors_are_manual' => 'boolean',
    ];

    protected $fillable = [
        'publisher_id',
        'type',
        'title',
        'slug',
        'summary',
        'description',
        'price_amount',
        'status',
        'primary_color',
        'secondary_color',
        'colors_are_manual',
        'published_at',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);

        $this->addMediaCollection('cover_variants')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);

        $this->addMediaCollection('artworks')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);

        $this->addMediaCollection('trailers')
            ->singleFile()
            ->acceptsMimeTypes(['video/mp4', 'video/webm', 'video/quicktime']);

        $this->addMediaCollection('gameplay')
            ->acceptsMimeTypes(['video/mp4', 'video/webm', 'video/quicktime']);

        $this->addMediaCollection('short_plays')
            ->acceptsMimeTypes(['video/mp4', 'video/webm', 'video/quicktime']);

        $this->addMediaCollection('videos')
            ->acceptsMimeTypes(['video/mp4', 'video/webm', 'video/quicktime']);

        $this->addMediaCollection('extra_media')
            ->acceptsMimeTypes([
                'image/jpeg', 'image/png', 'image/webp', 'image/avif',
                'video/mp4', 'video/webm', 'video/quicktime',
            ]);
    }

    /** @return list<string> */
    public function requiredMediaIssues(): array
    {
        $issues = [];
        $coverCount = $this->getMedia('cover')->count();
        $trailerCount = $this->getMedia('trailers')->count();
        $gameplayCount = $this->getMedia('gameplay')->count();
        $artworkCount = $this->getMedia('artworks')->count();

        if ($coverCount !== 1) {
            $issues[] = 'Ajouter une cover.';
        }

        if ($trailerCount !== 1) {
            $issues[] = 'Ajouter un trailer.';
        }

        if ($gameplayCount < 1 || $gameplayCount > 2) {
            $issues[] = 'Ajouter un ou deux gameplays.';
        }

        if ($artworkCount < 1 || $artworkCount > 6) {
            $issues[] = 'Ajouter entre un et six artworks.';
        }

        return $issues;
    }

    public function hasRequiredMedia(): bool
    {
        return $this->requiredMediaIssues() === [];
    }

    public function scopeReadyForCatalog(Builder $query): Builder
    {
        return $query
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'cover'), '=', 1)
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'trailers'), '=', 1)
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'gameplay'), '>=', 1)
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'gameplay'), '<=', 2)
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'artworks'), '>=', 1)
            ->whereHas('media', fn (Builder $media) => $media->where('collection_name', 'artworks'), '<=', 6);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->using(CategoryProduct::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->using(GenreProduct::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ProductVersion::class);
    }

    public function systemRequirements(): HasMany
    {
        return $this->hasMany(SystemRequirement::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(ProductPriceHistory::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function licences(): HasMany
    {
        return $this->hasMany(Licence::class);
    }
}
