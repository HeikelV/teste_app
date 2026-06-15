<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClienteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_guests_cannot_access_client_endpoints()
    {
        $this->get(route('clientes.index'))->assertRedirect(route('login'));
        $this->get(route('clientes.create'))->assertRedirect(route('login'));
        $this->post(route('clientes.store'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_clients_index()
    {
        $response = $this->actingAs($this->user)->get(route('clientes.index'));
        $response->assertStatus(200);
    }

    public function test_it_requires_validation_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('clientes.store'), []);

        $response->assertSessionHasErrors(['nombre', 'telefono', 'email', 'foto']);
    }

    public function test_it_requires_a_strict_email_format()
    {
        $response = $this->actingAs($this->user)
            ->post(route('clientes.store'), [
                'nombre' => 'Test Name',
                'telefono' => '12345678',
                'email' => 'invalidemail@domain',
                'foto' => UploadedFile::fake()->image('profile.jpg'),
            ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_it_can_create_a_client_with_photo()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('profile.jpg');

        $response = $this->actingAs($this->user)
            ->post(route('clientes.store'), [
                'nombre' => 'Test Client',
                'telefono' => '999999999',
                'email' => 'test@client.com',
                'foto' => $file,
            ]);

        $response->assertRedirect(route('clientes.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Test Client',
            'email' => 'test@client.com',
        ]);

        $cliente = Cliente::first();
        $this->assertNotNull($cliente->foto);

        Storage::disk('public')->assertExists($cliente->foto);
    }

    public function test_updating_a_client_photo_removes_the_old_one()
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->image('old_photo.jpg');
        $oldPath = $oldFile->store('clientes', 'public');

        $cliente = Cliente::create([
            'nombre' => 'Client Name',
            'telefono' => '123456',
            'email' => 'client@email.com',
            'foto' => $oldPath,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $newFile = UploadedFile::fake()->image('new_photo.jpg');

        $response = $this->actingAs($this->user)
            ->put(route('clientes.update', $cliente), [
                'nombre' => 'Updated Name',
                'telefono' => '654321',
                'email' => 'client@email.com',
                'foto' => $newFile,
            ]);

        $response->assertRedirect(route('clientes.index'));

        $cliente->refresh();

        Storage::disk('public')->assertExists($cliente->foto);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_deleting_a_client_removes_the_photo_from_disk()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('photo.jpg');
        $path = $file->store('clientes', 'public');

        $cliente = Cliente::create([
            'nombre' => 'Delete Me',
            'telefono' => '000000',
            'email' => 'delete@me.com',
            'foto' => $path,
        ]);

        Storage::disk('public')->assertExists($path);

        $response = $this->actingAs($this->user)
            ->delete(route('clientes.destroy', $cliente));

        $response->assertRedirect(route('clientes.index'));

        $this->assertDatabaseMissing('clientes', [
            'id' => $cliente->id,
        ]);

        Storage::disk('public')->assertMissing($path);
    }
}
