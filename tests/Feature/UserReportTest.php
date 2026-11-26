<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('admin can print the user report', function () {
    $adminRole = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $userRole = Role::create(['name' => 'petugas']);
    $reportedUser = User::factory()->create([
        'name' => 'Petugas Laporan',
        'email' => 'petugas.laporan@example.com',
    ]);
    $reportedUser->assignRole($userRole);

    $response = $this->actingAs($admin)->get(route('user.laporan'));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

test('non-admin cannot print the user report', function () {
    Role::create(['name' => 'petugas']);
    $user = User::factory()->create();
    $user->assignRole('petugas');

    $this->actingAs($user)
        ->get(route('user.laporan'))
        ->assertForbidden();
});
