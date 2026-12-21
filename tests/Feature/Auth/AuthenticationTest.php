<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Livewire\Volt\Volt as LivewireVolt;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('la página de inicio presenta el acceso para clientes y trabajadores', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Tipo de cuenta')
        ->assertSee('Cliente')
        ->assertSee('Trabajador')
        ->assertSee('Correo electrónico')
        ->assertSee('Contraseña')
        ->assertSee('Regístrate')
        ->assertDontSee('Explorar habitaciones');
});

test('la página de inicio permite volver al panel con una sesión activa', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $cliente = User::factory()->create();
    $cliente->assignRole('cliente');

    $this->actingAs($cliente)->get(route('home'))
        ->assertOk()
        ->assertSee('Ir a mi panel')
        ->assertSee(route('mis-reservaciones'))
        ->assertSee('Cerrar sesión');
});

test('el acceso conserva el tipo de cuenta cuando las credenciales fallan', function () {
    $this->from(route('home'))->post(route('login'), [
        'email' => 'cliente@example.com',
        'password' => 'incorrecta',
        'role' => 'clientes',
    ])->assertRedirect(route('home'))->assertSessionHasErrors('email')
        ->assertSessionHasInput('role', 'clientes');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('clientes cannot authenticate through the personal login section', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $cliente = User::factory()->create();
    $cliente->assignRole('cliente');

    $response = $this->post('/login', [
        'email' => $cliente->email,
        'password' => 'password',
        'role' => 'personal',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors(['email' => 'El usuario no está registrado']);
});

test('personal employees can authenticate through the personal login section', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $gerente = User::factory()->create();
    $gerente->assignRole('gerente');

    $response = $this->post('/login', [
        'email' => $gerente->email,
        'password' => 'password',
        'role' => 'personal',
    ]);

    $this->assertAuthenticatedAs($gerente);
    $response->assertRedirect('/dashboard');
});

test('clientes can authenticate through the clientes login section', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $cliente = User::factory()->create();
    $cliente->assignRole('cliente');

    $response = $this->post('/login', [
        'email' => $cliente->email,
        'password' => 'password',
        'role' => 'clientes',
    ]);

    $this->assertAuthenticatedAs($cliente);
    $response->assertRedirect(route('mis-reservaciones', absolute: false));
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
