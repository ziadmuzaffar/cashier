<?php

use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $admin = User::create([
        'name' => 'Test Admin',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
    $this->actingAs($admin);
});

test('admin can see branches list', function () {
    $branch = Branch::create([
        'name' => 'فرع الرياض',
        'code' => 'BR-RUH',
    ]);

    $response = $this->get(route('admin.branches.index'));

    $response->assertStatus(200);
    $response->assertSee('فرع الرياض');
    $response->assertSee('BR-RUH');
});

test('admin can see create branch form', function () {
    $response = $this->get(route('admin.branches.create'));
    $response->assertStatus(200);
});

test('admin can store new branch', function () {
    $response = $this->post(route('admin.branches.store'), [
        'name' => 'فرع الدمام',
        'code' => 'BR-DMM',
        'phone' => '0139999999',
        'address' => 'الدمام حي الشاطئ',
        'status' => '1',
    ]);

    $response->assertRedirect(route('admin.branches.index'));
    $this->assertDatabaseHas('branches', [
        'name' => 'فرع الدمام',
        'code' => 'BR-DMM',
        'phone' => '0139999999',
        'address' => 'الدمام حي الشاطئ',
        'status' => true,
    ]);
});

test('admin can edit branch form', function () {
    $branch = Branch::create(['name' => 'فرع الرياض']);

    $response = $this->get(route('admin.branches.edit', $branch));

    $response->assertStatus(200);
    $response->assertSee('فرع الرياض');
});

test('admin can update branch', function () {
    $branch = Branch::create([
        'name' => 'فرع الرياض القديم',
        'code' => 'BR-OLD',
    ]);

    $response = $this->put(route('admin.branches.update', $branch), [
        'name' => 'فرع الرياض الجديد',
        'code' => 'BR-NEW',
        'phone' => '0115555555',
        'address' => 'العنوان الجديد',
        'status' => '1',
    ]);

    $response->assertRedirect(route('admin.branches.index'));
    $this->assertDatabaseHas('branches', [
        'id' => $branch->id,
        'name' => 'فرع الرياض الجديد',
        'code' => 'BR-NEW',
        'address' => 'العنوان الجديد',
        'status' => true,
    ]);
});

test('admin can toggle branch status', function () {
    $branch = Branch::create([
        'name' => 'فرع الرياض',
        'status' => true,
    ]);

    $response = $this->patch(route('admin.branches.toggle-status', $branch));

    $response->assertRedirect(route('admin.branches.index'));
    expect($branch->fresh()->status)->toBeFalse();
});

test('admin cannot delete branch with active warehouses', function () {
    $branch = Branch::create([
        'name' => 'فرع الرياض',
    ]);

    $warehouse = Warehouse::create([
        'branch_id' => $branch->id,
        'name' => 'مستودع الرياض',
        'code' => 'WH-RUH',
    ]);

    $response = $this->delete(route('admin.branches.destroy', $branch));

    $response->assertRedirect(route('admin.branches.index'));
    $this->assertDatabaseHas('branches', ['id' => $branch->id]);
    $response->assertSessionHas('error');
});

test('admin can delete branch with no relationships', function () {
    $branch = Branch::create([
        'name' => 'فرع معزول',
    ]);

    $response = $this->delete(route('admin.branches.destroy', $branch));

    $response->assertRedirect(route('admin.branches.index'));
    $this->assertDatabaseMissing('branches', ['id' => $branch->id]);
    $response->assertSessionHas('success');
});

test('admin can see branch show page', function () {
    $branch = Branch::create([
        'name' => 'فرع الرياض التفصيلي',
        'code' => 'BR-RUH-SHOW',
    ]);

    $response = $this->get(route('admin.branches.show', $branch));

    $response->assertStatus(200);
    $response->assertSee('فرع الرياض التفصيلي');
    $response->assertSee('BR-RUH-SHOW');
});

test('admin can search branches via ajax', function () {
    Branch::create([
        'name' => 'فرع الرياض',
        'code' => 'BR-RUH',
    ]);
    Branch::create([
        'name' => 'فرع جدة',
        'code' => 'BR-JED',
    ]);

    $response = $this->get(route('admin.branches.index', ['search' => 'جدة']), [
        'X-Requested-With' => 'XMLHttpRequest'
    ]);

    $response->assertStatus(200);
    $response->assertSee('فرع جدة');
    $response->assertDontSee('فرع الرياض');
});

