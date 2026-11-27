<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        // Prepara el rol base requerido por la relación users.role_id
        $this->adminRole = Role::create([
            'nombre'      => 'administrador',
            'descripcion' => 'Acceso total al sistema',
        ]);
    }

    public function test_ruta_dashboard_redirige_a_login_sin_sesion(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_usuario_activo_puede_iniciar_sesion_y_ver_dashboard(): void
    {
        $user = User::create([
            'name'     => 'Administrador BLCK',
            'email'    => 'admin@blckco.test',
            'password' => 'Cambiar_2026*',
            'role_id'  => $this->adminRole->id,
            'activo'   => true,
        ]);

        $response = $this->post(route('login.store'), [
            'email'    => 'admin@blckco.test',
            'password' => 'Cambiar_2026*',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        // Verifica que ultimo_acceso se haya registrado
        $this->assertNotNull($user->fresh()->ultimo_acceso);

        // Verifica que el dashboard muestre nombre y rol
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Administrador BLCK')
            ->assertSee('administrador');
    }

    public function test_credenciales_invalidas_devuelven_error_generico_y_conservan_email(): void
    {
        User::create([
            'name'     => 'Administrador BLCK',
            'email'    => 'admin@blckco.test',
            'password' => 'Cambiar_2026*',
            'role_id'  => $this->adminRole->id,
            'activo'   => true,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email'    => 'admin@blckco.test',
            'password' => 'ClaveIncorrecta_999',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Credenciales incorrectas o usuario inactivo.',
        ]);
        $response->assertSessionHasInput('email', 'admin@blckco.test');
        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_puede_iniciar_sesion(): void
    {
        User::create([
            'name'     => 'Cajero Inactivo',
            'email'    => 'cajero.inactivo@blckco.test',
            'password' => 'Cambiar_2026*',
            'role_id'  => $this->adminRole->id,
            'activo'   => false,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email'    => 'cajero.inactivo@blckco.test',
            'password' => 'Cambiar_2026*',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Credenciales incorrectas o usuario inactivo.',
        ]);
        $this->assertGuest();
    }

    public function test_usuario_autenticado_puede_cerrar_sesion_y_pierde_acceso_a_dashboard(): void
    {
        $user = User::create([
            'name'     => 'Administrador BLCK',
            'email'    => 'admin@blckco.test',
            'password' => 'Cambiar_2026*',
            'role_id'  => $this->adminRole->id,
            'activo'   => true,
        ]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_rate_limiting_bloquea_al_sexto_intento_con_429(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->post(route('login.store'), [
                'email'    => 'admin@blckco.test',
                'password' => 'ClaveMala',
            ]);

            $this->assertNotEquals(429, $response->status(), "Falló en el intento {$i} antes de tiempo");
        }

        // 6.º intento dentro del mismo minuto: debe responder 429 Too Many Requests
        $sextoIntento = $this->post(route('login.store'), [
            'email'    => 'admin@blckco.test',
            'password' => 'ClaveMala',
        ]);

        $sextoIntento->assertStatus(429);
    }
}