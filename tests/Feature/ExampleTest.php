<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;

class ExampleTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_admin_dashboard_can_be_rendered(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Test Admin',
            'email' => 'testadmin@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_user_dashboard_can_be_rendered(): void
    {
        $warga = User::create([
            'nama_lengkap' => 'Test Warga',
            'email' => 'testwarga@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'warga',
            'wilayah_rw' => 'RW 01',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($warga)->get('/');
        $response->assertStatus(200);
    }

    public function test_owner_can_access_admin_dashboard(): void
    {
        $owner = User::create([
            'nama_lengkap' => 'Test Owner',
            'email' => 'testowner@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'owner',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($owner)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_cannot_delete_owner(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Test Admin Delete',
            'email' => 'testadmindelete@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'Aktif',
        ]);

        $owner = User::create([
            'nama_lengkap' => 'Test Owner Delete',
            'email' => 'testownerdelete@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'owner',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->delete('/admin/users/' . $owner->id);
        $response->assertRedirect('/admin?tab=users');
        $response->assertSessionHas('error', 'Anda tidak memiliki hak akses untuk menghapus data pemilik (Owner).');
    }

    public function test_admin_creating_user_redirects_to_users_tab(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Test Admin Create',
            'email' => 'testadmincreate@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->post('/admin/users', [
            'nama_lengkap' => 'New User Test',
            'email' => 'newusertest@example.com',
            'password' => 'password123',
            'peran' => 'warga',
            'wilayah_rw' => 'RW 02',
        ]);

        $response->assertRedirect('/admin?tab=users');
        $response->assertSessionHas('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function test_admin_updating_user_redirects_to_users_tab(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Test Admin Update',
            'email' => 'testadminupdate@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'Aktif',
        ]);

        $targetUser = User::create([
            'nama_lengkap' => 'Target User Update',
            'email' => 'targetuserupdate@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'warga',
            'wilayah_rw' => 'RW 02',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->put('/admin/users/' . $targetUser->id, [
            'nama_lengkap' => 'Updated User Test',
            'email' => 'updatedusertest@example.com',
            'password' => '',
            'peran' => 'warga',
            'wilayah_rw' => 'RW 03',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect('/admin?tab=users');
        $response->assertSessionHas('success', 'Data pengguna berhasil diperbarui.');
    }

    public function test_admin_deleting_user_redirects_to_users_tab(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Test Admin Destroyer',
            'email' => 'testadmindestroyer@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'Aktif',
        ]);

        $targetUser = User::create([
            'nama_lengkap' => 'Target User Destroy',
            'email' => 'targetuserdestroy@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'warga',
            'wilayah_rw' => 'RW 02',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->delete('/admin/users/' . $targetUser->id);
        $response->assertRedirect('/admin?tab=users');
        $response->assertSessionHas('success', 'Pengguna berhasil dihapus.');
    }

    public function test_citizen_submitting_deposit_saves_to_db_and_redirects(): void
    {
        $warga = User::create([
            'nama_lengkap' => 'Test Warga Deposit',
            'email' => 'wargadeposit@example.com',
            'password' => Hash::make('password123'),
            'peran' => 'warga',
            'wilayah_rw' => 'RW 04',
            'status' => 'Aktif',
        ]);

        $response = $this->actingAs($warga)->post('/deposits', [
            'tanggal_input' => '2026-06-23',
            'berat_sampah' => '10.5',
            'jenis_sampah' => 'Sisa Dapur',
        ]);

        $response->assertRedirect('/?tab=logbook');
        $response->assertSessionHas('success', 'Data Setoran Sampah Organik Berhasil Disimpan!');

        $this->assertDatabaseHas('compost_logs', [
            'user_id' => $warga->id,
            'nama_penyumbang' => 'Test Warga Deposit',
            'wilayah_rw' => 'RW 04',
            'berat_sampah' => 10.5,
            'jenis_sampah' => 'Sisa Dapur',
            'tanggal_input' => '2026-06-23',
            'tanggal_panen_estimasi' => '2026-07-23',
        ]);
    }
}

