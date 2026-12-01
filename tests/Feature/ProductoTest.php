<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_products(): void
    {
        $this->signIn();

        $producto = Producto::factory()->create([
            'nombre' => 'Café de origen',
            'precio' => 18.50,
            'stock' => 24,
        ]);

        $this->get(route('productos.index'))
            ->assertOk()
            ->assertSee('Café de origen')
            ->assertSee('$18.50')
            ->assertSee('24');

        $this->assertModelExists($producto);
    }

    public function test_create_and_edit_forms_render(): void
    {
        $this->signIn();

        $producto = Producto::factory()->create([
            'nombre' => 'Taza de cerámica',
        ]);

        $this->get(route('productos.create'))
            ->assertOk()
            ->assertSee('Registrar producto');

        $this->get(route('productos.edit', $producto))
            ->assertOk()
            ->assertSee('Taza de cerámica')
            ->assertSee('Guardar cambios');
    }

    public function test_store_persists_a_product_and_confirms(): void
    {
        $this->signIn();

        $payload = [
            'nombre' => 'Vela de soya',
            'precio' => '15.25',
            'stock' => 18,
            'descripcion' => 'Aroma a cedro.',
        ];

        $this->post(route('productos.store'), $payload)
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success', 'Producto registrado correctamente.');

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Vela de soya',
            'precio' => '15.25',
            'stock' => 18,
            'descripcion' => 'Aroma a cedro.',
        ]);
    }

    public function test_store_accepts_a_price_written_with_a_comma(): void
    {
        $this->signIn();

        $this->post(route('productos.store'), [
            'nombre' => 'Doritos',
            'precio' => '1,50',
            'stock' => 25,
            'descripcion' => 'Bolsa de Doritos',
        ])
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success', 'Producto registrado correctamente.');

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Doritos',
            'precio' => '1.50',
            'stock' => 25,
            'descripcion' => 'Bolsa de Doritos',
        ]);
    }

    public function test_store_rejects_an_empty_payload(): void
    {
        $this->signIn();

        $this->from(route('productos.create'))
            ->post(route('productos.store'), [])
            ->assertRedirect(route('productos.create'))
            ->assertSessionHasErrors([
                'nombre' => 'El nombre es obligatorio.',
                'precio' => 'El precio es obligatorio.',
                'stock' => 'El stock es obligatorio.',
            ]);

        $this->assertDatabaseCount('productos', 0);
    }

    #[DataProvider('invalidProductPayloads')]
    public function test_store_rejects_invalid_values(array $overrides, string $field, string $message): void
    {
        $this->signIn();

        $payload = array_merge([
            'nombre' => 'Bolso de lona',
            'precio' => '34.90',
            'stock' => 3,
            'descripcion' => 'Asas reforzadas.',
        ], $overrides);

        $this->from(route('productos.create'))
            ->post(route('productos.store'), $payload)
            ->assertRedirect(route('productos.create'))
            ->assertSessionHasErrors([
                $field => $message,
            ]);

        $this->assertDatabaseCount('productos', 0);
    }

    public function test_update_changes_a_product_and_confirms(): void
    {
        $this->signIn();

        $producto = Producto::factory()->create();

        $this->put(route('productos.update', $producto), [
            'nombre' => 'Cuaderno de lino',
            'precio' => '9.75',
            'stock' => 4,
            'descripcion' => 'Tapa dura.',
        ])
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success', 'Producto actualizado correctamente.');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Cuaderno de lino',
            'precio' => '9.75',
            'stock' => 4,
            'descripcion' => 'Tapa dura.',
        ]);
    }

    public function test_destroy_deletes_a_product_and_confirms(): void
    {
        $this->signIn();

        $producto = Producto::factory()->create([
            'nombre' => 'Audífonos inalámbricos',
        ]);

        $this->delete(route('productos.destroy', $producto))
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success', 'Producto eliminado correctamente.');

        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id,
        ]);
    }

    private function signIn(): User
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        return $user;
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string, 2: string}>
     */
    public static function invalidProductPayloads(): array
    {
        return [
            'nombre demasiado largo' => [['nombre' => str_repeat('a', 256)], 'nombre', 'El nombre no puede superar los 255 caracteres.'],
            'precio no numérico' => [['precio' => 'gratis'], 'precio', 'El precio debe ser un número.'],
            'precio negativo' => [['precio' => '-1'], 'precio', 'El precio no puede ser negativo.'],
            'precio con más de dos decimales' => [['precio' => '10.999'], 'precio', 'El precio debe tener como máximo 2 decimales.'],
            'stock no entero' => [['stock' => '1.5'], 'stock', 'El stock debe ser un número entero.'],
            'stock negativo' => [['stock' => -3], 'stock', 'El stock no puede ser negativo.'],
            'descripcion demasiado larga' => [['descripcion' => str_repeat('a', 5001)], 'descripcion', 'La descripción no puede superar los 5000 caracteres.'],
        ];
    }
}
