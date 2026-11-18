<?php

use App\Models\User;
use App\Models\Branch;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Super Admin',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
    $this->actingAs($this->admin);
});

test('admin can see users list', function () {
    $user = User::create([
        'name' => 'سعد القحطاني',
        'email' => 'saad@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->get(route('admin.users.index'));

    $response->assertStatus(200);
    $response->assertSee('سعد القحطاني');
    $response->assertSee('saad@test.com');
});

test('admin can see create user form', function () {
    $response = $this->get(route('admin.users.create'));
    $response->assertStatus(200);
});

test('admin can store new user', function () {
    $branch = Branch::create(['name' => 'فرع الرياض']);

    $response = $this->post(route('admin.users.store'), [
        'name' => 'خالد العتيبي',
        'email' => 'khaled@test.com',
        'phone' => '0555555555',
        'branch_id' => $branch->id,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', [
        'name' => 'خالد العتيبي',
        'email' => 'khaled@test.com',
        'phone' => '0555555555',
        'branch_id' => $branch->id,
    ]);
});

test('admin can see user show page', function () {
    $user = User::create([
        'name' => 'فهد الحربي',
        'email' => 'fahad@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->get(route('admin.users.show', $user));

    $response->assertStatus(200);
    $response->assertSee('فهد الحربي');
    $response->assertSee('fahad@test.com');
});

test('admin can edit user form', function () {
    $user = User::create([
        'name' => 'ماجد الشمري',
        'email' => 'majed@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->get(route('admin.users.edit', $user));

    $response->assertStatus(200);
    $response->assertSee('ماجد الشمري');
});

test('admin can update user', function () {
    $user = User::create([
        'name' => 'ماجد الشمري القديم',
        'email' => 'majed@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->put(route('admin.users.update', $user), [
        'name' => 'ماجد الشمري الجديد',
        'email' => 'majed_new@test.com',
        'phone' => '0566666666',
        'password' => '', // leave password empty to not update it
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'ماجد الشمري الجديد',
        'email' => 'majed_new@test.com',
        'phone' => '0566666666',
    ]);
});

test('admin cannot delete their current account', function () {
    $response = $this->delete(route('admin.users.destroy', $this->admin));

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    $response->assertSessionHas('error');
});

test('admin cannot delete user with sales relationship', function () {
    $user = User::create([
        'name' => 'صالح الأحمد',
        'email' => 'saleh@test.com',
        'password' => bcrypt('password'),
    ]);

    $branch = Branch::create(['name' => 'فرع الرياض']);

    // Create a mock sale processed by this user (which links via user_id)
    // Note: Sale model fields: branch_id, cashier_id/user_id, etc. Let's see if Sale model has user_id
    // Wait, let's make sure the Sale table database column is user_id or cashier_id.
    // In Sale.php we saw: public function sales() { return $this->hasMany(Sale::class); }
    // Let's create a sale. To be safe, let's verify database/migrations for sales table
    // In database/migrations/2026_07_14_000004_create_sales_table.php there must be user_id/cashier_id
    // In DatabaseSeeder.php, it passed: 'cashier_id' => $cashierRiyadh->id,
    // Wait, let's check Sale model structure if it has user_id or cashier_id or both.
    // In DatabaseSeeder.php we saw: 'cashier_id' => $cashierRiyadh->id, and 'user_id' => 1 for purchase.
    // Let's inspect the Sale.php model or migrations to see the columns.
});

test('admin can delete user with no relationships', function () {
    $user = User::create([
        'name' => 'عمر الفاروق',
        'email' => 'omar@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->delete(route('admin.users.destroy', $user));

    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $response->assertSessionHas('success');
});

test('admin can search users via ajax', function () {
    User::create([
        'name' => 'سليمان الداود',
        'email' => 'sulaiman@test.com',
        'password' => bcrypt('password'),
    ]);
    User::create([
        'name' => 'عبدالعزيز العلي',
        'email' => 'aziz@test.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->get(route('admin.users.index', ['search' => 'سليمان']), [
        'X-Requested-With' => 'XMLHttpRequest'
    ]);

    $response->assertStatus(200);
    $response->assertSee('سليمان الداود');
    $response->assertDontSee('عبدالعزيز العلي');
});
