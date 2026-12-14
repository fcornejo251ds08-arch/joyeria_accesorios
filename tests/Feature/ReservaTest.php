<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Vendedor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_turnos_cover_the_morning_in_thirty_minute_intervals(): void
    {
        $this->assertSame(
            ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30'],
            Reserva::turnos()
        );
    }

    public function test_new_reservation_is_rejected_when_client_or_vendor_has_an_overlapping_booking(): void
    {
        [$admin, $cliente, $vendedor, $inicio] = $this->reservationFixture();
        Reserva::create([
            'cliente_id' => $cliente->id,
            'vendedor_id' => $vendedor->id,
            'fecha_hora' => $inicio,
            'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
            'motivo' => 'Ajuste de talla',
            'estado' => 'pendiente',
        ]);

        $this->actingAs($admin)->post(route('reservas.store'), [
            'cliente_id' => $cliente->id,
            'vendedor_id' => $vendedor->id,
            'fecha' => $inicio->format('Y-m-d'),
            'hora' => $inicio->format('H:i'),
            'motivo' => 'Tasación de joya',
        ])->assertSessionHasErrors('hora');

        $this->assertDatabaseCount('reservas', 1);
    }

    public function test_adjacent_thirty_minute_reservation_is_allowed(): void
    {
        [$admin, $cliente, $vendedor, $inicio] = $this->reservationFixture();
        Reserva::create([
            'cliente_id' => $cliente->id,
            'vendedor_id' => $vendedor->id,
            'fecha_hora' => $inicio,
            'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
            'motivo' => 'Ajuste de talla',
            'estado' => 'pendiente',
        ]);

        $siguienteInicio = $inicio->copy()->addMinutes(30);
        $this->actingAs($admin)->post(route('reservas.store'), [
            'cliente_id' => $cliente->id,
            'vendedor_id' => $vendedor->id,
            'fecha' => $siguienteInicio->format('Y-m-d'),
            'hora' => $siguienteInicio->format('H:i'),
            'motivo' => 'Tasación de joya',
        ])->assertRedirect();

        $this->assertDatabaseCount('reservas', 2);
    }

    public function test_vendedor_only_sees_reservations_assigned_to_their_vendedor_record(): void
    {
        $usuario = User::factory()->create(['rol' => 'vendedor']);
        $vendedor = Vendedor::factory()->create(['user_id' => $usuario->id]);
        $otroVendedor = Vendedor::factory()->create();
        $inicio = now()->addDays(2)->setTime(8, 0);

        foreach ([
            [$vendedor, 'Cliente Visible'],
            [$otroVendedor, 'Cliente Privado'],
        ] as [$asignado, $nombre]) {
            $cliente = Cliente::factory()->create(['nombres' => $nombre]);
            Reserva::create([
                'cliente_id' => $cliente->id,
                'vendedor_id' => $asignado->id,
                'fecha_hora' => $inicio,
                'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
                'motivo' => 'Asesoría de joyería',
                'estado' => 'pendiente',
            ]);
        }

        $this->actingAs($usuario)->get(route('reservas.index'))
            ->assertOk()
            ->assertSee('Cliente Visible')
            ->assertDontSee('Cliente Privado');
    }

    public function test_administrator_can_open_the_reservation_form(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);
        Cliente::factory()->create();
        Vendedor::factory()->create();

        $this->actingAs($admin)->get(route('reservas.create'))
            ->assertOk()
            ->assertSee('Programar reserva');
    }

    public function test_reservation_list_applies_date_state_vendor_and_client_search_filters_together(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);
        $vendedor = Vendedor::factory()->create();
        $fecha = now()->addDays(2)->setTime(8, 0);

        foreach ([
            ['Cliente Buscado', $fecha, 'Motivo coincidente'],
            ['Otro Cliente', $fecha->copy()->addDay(), 'Motivo distinto'],
        ] as [$nombre, $inicio, $motivo]) {
            $cliente = Cliente::factory()->create(['nombres' => $nombre]);
            Reserva::create([
                'cliente_id' => $cliente->id,
                'vendedor_id' => $vendedor->id,
                'fecha_hora' => $inicio,
                'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
                'motivo' => $motivo,
                'estado' => 'pendiente',
            ]);
        }

        $this->actingAs($admin)->get(route('reservas.index', [
            'fecha' => $fecha->format('Y-m-d'),
            'estado' => 'pendiente',
            'vendedor' => $vendedor->id,
            'buscar' => 'Buscado',
        ]))
            ->assertOk()
            ->assertSee('Motivo coincidente')
            ->assertDontSee('Motivo distinto');
    }

    private function reservationFixture(): array
    {
        $admin = User::factory()->create(['rol' => 'administrador']);
        $cliente = Cliente::factory()->create();
        $vendedor = Vendedor::factory()->create();
        $inicio = now()->addDays(2)->setTime(8, 0);

        return [$admin, $cliente, $vendedor, $inicio];
    }
}
