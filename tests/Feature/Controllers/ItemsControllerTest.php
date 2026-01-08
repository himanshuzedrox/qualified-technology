<?php

use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Faker\fake;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

mutates(\App\Http\Controllers\ItemsController::class);

describe('Guests', function () {
    test("Can't access items index", function () {
        get(route('items.index'))
            ->assertRedirectToRoute('login');
    });

    test("Can't access items create page", function () {
        get(route('items.create'))
            ->assertRedirectToRoute('login');
    });

    test("Can't create an item", function () {
        post(route('items.store'), [
            'title' => fake()->sentence(),
        ])
            ->assertRedirectToRoute('login');
    });

    test("Can't access items edit page", function () {
        $item = Item::factory()->create();

        get(route('items.edit', $item))
            ->assertRedirectToRoute('login');
    });

    test("Can't update an item", function () {
        $item = Item::factory()->create();

        patch(route('items.update', $item), [
            'title' => fake()->sentence(),
        ])
            ->assertRedirectToRoute('login');
    });

    test("Can't delete an item", function () {
        $item = Item::factory()->create();

        delete(route('items.destroy', $item))
            ->assertRedirectToRoute('login');
    });
});

describe('Authenticated Users - Index', function () {
    test('Can view their own items', function () {
        $user = User::factory()->create();
        $items = Item::factory()->count(5)->create(['created_by' => $user->id]);
        Item::factory()->count(3)->create(); // Other user's items

        actingAs($user)
            ->get(route('items.index'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Index')
                    ->has('items.data', 5)
            );
    });

    test('Super admin can view all items', function () {
        $superAdmin = superAdminUser();
        $user = User::factory()->create();
        Item::factory()->count(3)->create(['created_by' => $user->id]);
        Item::factory()->count(2)->create(['created_by' => $superAdmin->id]);

        actingAs($superAdmin)
            ->get(route('items.index'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Index')
                    ->has('items.data', 5)
            );
    });

    test('Items are paginated', function () {
        $user = User::factory()->create();
        Item::factory()->count(15)->create(['created_by' => $user->id]);

        actingAs($user)
            ->get(route('items.index'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Index')
                    ->has('items.data', 5) // First page has 5 items
            );
    });
});

describe('Authenticated Users - Create', function () {
    test('Can access create page', function () {
        $user = User::factory()->create();

        actingAs($user)
            ->get(route('items.create'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Create')
            );
    });
});

describe('Authenticated Users - Store', function () {
    beforeEach(function () {
        Storage::fake('public');
    });

    test('Can create an item without image', function () {
        $user = User::factory()->create();
        $title = fake()->sentence();
        $description = fake()->paragraph();

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => $title,
                'description' => $description,
            ])
            ->assertRedirectToRoute('items.index')
            ->assertSessionHas('success', __('item.created'));

        assertDatabaseHas(Item::class, [
            'title' => $title,
            'description' => $description,
            'created_by' => $user->id,
            'image' => null,
        ]);
    });

    test('Can create an item with image', function () {
        $user = User::factory()->create();
        $title = fake()->sentence();
        $image = UploadedFile::fake()->image('item.jpg', 600, 400);

        $response = actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => $title,
                'image' => $image,
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.created'));

        $item = Item::where('title', $title)->first();

        expect($item)->not->toBeNull();
        expect($item->image)->not->toBeNull();
        expect($item->created_by)->toBe($user->id);
        Storage::disk('public')->assertExists($item->image);
    });

    test('Created by is set automatically', function () {
        $user = User::factory()->create();

        $response = actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => fake()->sentence(),
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.created'));

        $item = Item::latest()->first();

        expect($item->created_by)->toBe($user->id);
    });

    test('Validates title is required', function () {
        $user = User::factory()->create();

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'description' => fake()->paragraph(),
            ])
            ->assertSessionHasErrors(['title']);
    });

    test('Validates title is string', function () {
        $user = User::factory()->create();

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => 12345,
            ])
            ->assertSessionHasErrors(['title']);
    });

    test('Validates title max length', function () {
        $user = User::factory()->create();

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => str_repeat('a', 256),
            ])
            ->assertSessionHasErrors(['title']);
    });

    test('Validates image is an image file', function () {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100);

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => fake()->sentence(),
                'image' => $file,
            ])
            ->assertSessionHasErrors(['image']);
    });

    test('Validates image max size', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('large.jpg')->size(3000); // 3MB

        actingAs($user)
            ->fromRoute('items.create')
            ->post(route('items.store'), [
                'title' => fake()->sentence(),
                'image' => $image,
            ])
            ->assertSessionHasErrors(['image']);
    });
});

describe('Authenticated Users - Edit', function () {
    test('Can edit their own item', function () {
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        actingAs($user)
            ->get(route('items.edit', $item))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Edit')
                    ->has('item')
                    ->where('item.id', $item->id)
            );
    });

    test("Can't edit other user's item", function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $otherUser->id]);

        actingAs($user)
            ->get(route('items.edit', $item))
            ->assertForbidden();
    });

    test('Super admin can edit any item', function () {
        $superAdmin = superAdminUser();
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        actingAs($superAdmin)
            ->get(route('items.edit', $item))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Items/Edit')
                    ->has('item')
            );
    });
});

describe('Authenticated Users - Update', function () {
    beforeEach(function () {
        Storage::fake('public');
    });

    test('Can update their own item', function () {
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);
        $newTitle = fake()->sentence();
        $newDescription = fake()->paragraph();

        $response = actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => $newTitle,
                'description' => $newDescription,
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.updated'));

        $item->refresh();

        expect($item->title)->toBe($newTitle);
        expect($item->description)->toBe($newDescription);
    });

    test('Can update item with new image', function () {
        $user = User::factory()->create();
        $oldImage = UploadedFile::fake()->image('old.jpg');
        $oldImagePath = $oldImage->store('images', 'public');
        $item = Item::factory()->create([
            'created_by' => $user->id,
            'image' => $oldImagePath,
        ]);
        $newImage = UploadedFile::fake()->image('new.jpg');

        $response = actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => $item->title,
                'image' => $newImage,
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.updated'));

        $item->refresh();

        expect($item->image)->not->toBe($oldImagePath);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($item->image);
    });

    test('Can remove image from item', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('item.jpg');
        $imagePath = $image->store('images', 'public');
        $item = Item::factory()->create([
            'created_by' => $user->id,
            'image' => $imagePath,
        ]);

        $response = actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => $item->title,
                'remove_image' => true,
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.updated'));

        $item->refresh();

        expect($item->image)->toBeNull();
        Storage::disk('public')->assertMissing($imagePath);
    });

    test("Can't update other user's item", function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $otherUser->id]);

        actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => fake()->sentence(),
            ])
            ->assertForbidden();
    });

    test('Super admin can update any item', function () {
        $superAdmin = superAdminUser();
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);
        $newTitle = fake()->sentence();

        $response = actingAs($superAdmin)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => $newTitle,
            ])
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.updated'));

        $item->refresh();

        expect($item->title)->toBe($newTitle);
    });

    test('Validates title is required on update', function () {
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'description' => fake()->paragraph(),
            ])
            ->assertSessionHasErrors(['title']);
    });

    test('Validates title max length on update', function () {
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        actingAs($user)
            ->fromRoute('items.edit', $item)
            ->patch(route('items.update', $item), [
                'title' => str_repeat('a', 256),
            ])
            ->assertSessionHasErrors(['title']);
    });
});

describe('Authenticated Users - Destroy', function () {
    beforeEach(function () {
        Storage::fake('public');
    });

    test('Can delete their own item', function () {
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        $response = actingAs($user)
            ->fromRoute('items.index')
            ->delete(route('items.destroy', $item))
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.deleted'));

        assertDatabaseMissing(Item::class, [
            'id' => $item->id,
        ]);
    });

    test('Deletes image when item is deleted', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('item.jpg');
        $imagePath = $image->store('images', 'public');
        $item = Item::factory()->create([
            'created_by' => $user->id,
            'image' => $imagePath,
        ]);

        $response = actingAs($user)
            ->fromRoute('items.index')
            ->delete(route('items.destroy', $item))
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.deleted'));

        Storage::disk('public')->assertMissing($imagePath);
    });

    test("Can't delete other user's item", function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $otherUser->id]);

        actingAs($user)
            ->fromRoute('items.index')
            ->delete(route('items.destroy', $item))
            ->assertForbidden();

        assertDatabaseHas(Item::class, [
            'id' => $item->id,
        ]);
    });

    test('Super admin can delete any item', function () {
        $superAdmin = superAdminUser();
        $user = User::factory()->create();
        $item = Item::factory()->create(['created_by' => $user->id]);

        $response = actingAs($superAdmin)
            ->fromRoute('items.index')
            ->delete(route('items.destroy', $item))
            ->assertRedirectToRoute('items.index');

        $response->assertSessionHas('success', __('item.deleted'));

        assertDatabaseMissing(Item::class, [
            'id' => $item->id,
        ]);
    });
});
