<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_the_product_crud(): void
    {
        $producto = Producto::factory()->create();

        $this->get(route('productos.index'))->assertRedirect(route('login'));
        $this->get(route('productos.create'))->assertRedirect(route('login'));
        $this->get(route('productos.edit', $producto))->assertRedirect(route('login'));
        $this->post(route('productos.store'), [])->assertRedirect(route('login'));
        $this->put(route('productos.update', $producto), [])->assertRedirect(route('login'));
        $this->delete(route('productos.destroy', $producto))->assertRedirect(route('login'));

        $this->assertModelExists($producto);
    }

    public function test_a_visitor_can_register_and_reaches_the_product_list(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Natalia Quintero',
            'email' => 'natalia@tienda.test',
            'password' => 'secreta123',
            'password_confirmation' => 'secreta123',
        ]);

        $response->assertRedirect(route('productos.index'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'natalia@tienda.test')->first();

        $this->assertNotNull($user);
        $this->assertNotSame('secreta123', $user->password);
        $this->assertTrue(Hash::check('secreta123', $user->password));
    }

    public function test_registration_rejects_invalid_accounts(): void
    {
        User::factory()->create([
            'email' => 'natalia@tienda.test',
        ]);

        $this->from(route('register'))
            ->post(route('register.store'), [])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'name' => 'El nombre es obligatorio.',
                'email' => 'El correo es obligatorio.',
                'password' => 'La contraseña es obligatoria.',
            ]);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Natalia',
                'email' => 'correo-invalido',
                'password' => 'secreta123',
                'password_confirmation' => 'secreta123',
            ])
            ->assertSessionHasErrors([
                'email' => 'El correo no tiene un formato válido.',
            ]);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Natalia',
                'email' => 'natalia@tienda.test',
                'password' => 'secreta123',
                'password_confirmation' => 'secreta123',
            ])
            ->assertSessionHasErrors([
                'email' => 'Ese correo ya está registrado.',
            ]);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Natalia',
                'email' => 'otra@tienda.test',
                'password' => 'corta',
                'password_confirmation' => 'distinta',
            ])
            ->assertSessionHasErrors([
                'password' => 'La confirmación de la contraseña no coincide.',
            ]);

        $this->assertGuest();
    }

    public function test_a_user_can_log_in_and_is_sent_to_the_product_list(): void
    {
        $user = User::factory()->create([
            'email' => 'natalia@tienda.test',
            'password' => 'secreta123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'natalia@tienda.test',
            'password' => 'secreta123',
        ])
            ->assertRedirect(route('productos.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_unknown_credentials(): void
    {
        User::factory()->create([
            'email' => 'natalia@tienda.test',
            'password' => 'secreta123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'natalia@tienda.test',
                'password' => 'incorrecta',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'El correo o la contraseña no son correctos.',
            ]);

        $this->assertGuest();
    }

    public function test_an_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_users_skip_the_login_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('productos.index'));
    }
}
