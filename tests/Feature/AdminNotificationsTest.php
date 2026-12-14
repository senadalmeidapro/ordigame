<?php

use App\Models\Catalog\Product;
use App\Models\Feedback\ProductReview;
use App\Models\User;
use App\Services\Notifications\AdminNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('stores a Filament database notification for every user holding a permission', function () {
    $permission = Permission::query()->create(['name' => 'catalog.manage', 'guard_name' => 'web']);
    $role = Role::query()->create(['name' => 'catalog_manager', 'guard_name' => 'web']);
    $role->givePermissionTo($permission);
    $user = User::query()->create([
        'name' => 'Catalogue', 'email' => 'notifier@example.test', 'password' => 'secret', 'status' => 'active',
    ]);
    $user->assignRole($role);

    app(AdminNotifier::class)->notifyPermission('catalog.manage', 'Jeu publié', 'Corps du message.');

    $notification = $user->notifications()->first();

    expect($notification)->not->toBeNull()
        ->and($notification->data['title'])->toBe('Jeu publié')
        ->and($notification->data['format'])->toBe('filament');
});

it('sends the daily admin reminders only once per day', function () {
    $permission = Permission::query()->create(['name' => 'reviews.moderate', 'guard_name' => 'web']);
    $role = Role::query()->create(['name' => 'catalog_manager', 'guard_name' => 'web']);
    $role->givePermissionTo($permission);
    $moderator = User::query()->create([
        'name' => 'Moderateur', 'email' => 'moderator@example.test', 'password' => 'secret', 'status' => 'active',
    ]);
    $moderator->assignRole($role);

    $customer = User::query()->create([
        'name' => 'Client', 'email' => 'reviewer@example.test', 'password' => 'secret', 'status' => 'active',
    ]);
    $product = Product::query()->create([
        'type' => 'game', 'title' => 'Jeu avis', 'slug' => 'jeu-avis', 'price_amount' => 1000, 'status' => 'draft',
    ]);
    ProductReview::query()->create([
        'product_id' => $product->id, 'user_id' => $customer->id, 'rating' => 5, 'body' => 'Excellent', 'status' => 'pending',
    ]);

    Artisan::call('admin:send-reminders');
    expect($moderator->notifications()->count())->toBe(1);

    Artisan::call('admin:send-reminders');
    expect($moderator->notifications()->count())->toBe(1);
});
