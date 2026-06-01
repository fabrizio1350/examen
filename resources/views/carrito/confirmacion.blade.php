{{-- resources/views/carrito/confirmacion.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Confirmar Pedido')

@section('contenido')

<div class="page-header">
    <h1 class="page-title">Confirmación de Pedido</h1>
    <a href="{{ route('carrito.index') }}" class="btn btn-ghost btn-sm">← Volver al carrito</a>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:1.5rem;align-items:start"
     class="confirm-layout">

    <div>
        <!-- Datos del cliente -->
        <div class="card" style="display:flex;gap:1.2rem;align-items:center;margin-bottom:1.2rem;
                                  background:linear-gradient(135deg,var(--ink),#2E2A25);
                                  border:none;position:relative;overflow:hidden">
            <div style="position:absolute;right:-20px;top:-20px;width:120px;height:120px;
                        border-radius:50%;background:rgba(200,90,58,.15)"></div>

            <!-- Avatar -->
            <div style="width:58px;height:58px;border-radius:50%;
                        background:var(--terracota);color:#fff;
                        display:flex;align-items:center;justify-content:center;
                        font-family:var(--font-head);font-size:1.3rem;font-weight:900;
                        flex-shrink:0;box-shadow:0 4px 12px rgba(200,90,58,.4)">
                {{ strtoupper(substr($usuario->name, 0, 1)) }}{{ strtoupper(substr(strstr($usuario->name, ' '), 1, 1)) }}
            </div>

            <div style="flex:1;z-index:1">
                <p style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;
                          color:rgba(245,240,232,.4);margin-bottom:.2rem">Cliente</p>
                <p style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;
                          color:var(--sand);margin-bottom:.1rem">{{ $usuario->name }}</p>
                <p style="color:rgba(245,240,232,.5);font-size:.85rem">{{ $usuario->email }}</p>
            </div>

            <div style="text-align:right;z-index:1;flex-shrink:0">
                <p style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;
                          color:rgba(245,240,232,.4);margin-bottom:.2rem">Fecha</p>
                <p style="color:var(--sand);font-size:.88rem;font-weight:500">{{ $fecha }}</p>
            </div>
        </div>

        <!-- Detalle de equipos -->
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Equipo</th>
                        <th>Marca</th>
                        <th style="text-align:right">Precio</th>
                        <th style="text-align:center">Cant.</th>
                        <th style="text-align:right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipos as $item)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:.7rem">
                                @if($item['equipo']->escudo && file_exists(public_path('img/equipos/' . $item['equipo']->escudo)))
                                    <img src="{{ asset('img/equipos/' . $item['equipo']->escudo) }}"
                                         style="width:38px;height:38px;object-fit:cover;border-radius:6px;flex-shrink:0">
                                @endif
                                <strong>{{ $item['equipo']->nombre }}</strong>
                            </div>
                        </td>
                        <td style="color:var(--ink-soft)">{{ $item['equipo']->ciudad }}</td>
                        <td style="text-align:right">S/. {{ number_format($item['equipo']->precio_membresia, 2) }}</td>
                        <td style="text-align:center">
                            <span style="background:var(--ink);color:var(--sand);border-radius:99px;
                                         padding:.15rem .65rem;font-size:.8rem;font-weight:700">
                                {{ $item['cantidad'] }}
                            </span>
                        </td>
                        <td style="text-align:right;font-weight:700;color:var(--terracota);font-family:var(--font-head)">
                            S/. {{ number_format($item['subtotal'], 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel de pago -->
    <div class="card" style="position:sticky;top:80px">
        <h3 style="font-family:var(--font-head);font-size:1.15rem;font-weight:700;
                   margin-bottom:1.3rem;color:var(--ink)">Resumen de pago</h3>

        <div style="display:flex;justify-content:space-between;font-size:.9rem;
                    padding:.5rem 0;border-bottom:1px solid var(--sand-dk);color:var(--ink-soft)">
            <span>Subtotal ({{ array_sum(array_column($equipos, 'cantidad')) }} items)</span>
            <span>S/. {{ number_format($total, 2) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.9rem;
                    padding:.5rem 0;border-bottom:1px solid var(--sand-dk);color:var(--ink-soft)">
            <span>Envío</span>
            <span style="color:var(--esmeralda);font-weight:600">Gratis</span>
        </div>
        <div style="display:flex;justify-content:space-between;
                    padding:1rem 0;border-top:2px solid var(--ink);margin-top:.5rem">
            <span style="font-family:var(--font-head);font-weight:700;font-size:1.1rem">Total</span>
            <span style="font-family:var(--font-head);font-weight:900;font-size:1.5rem;color:var(--terracota)">
                S/. {{ number_format($total, 2) }}
            </span>
        </div>

        <!-- Método de pago (visual) -->
        <div style="background:var(--sand);border-radius:var(--radius-sm);padding:.9rem 1rem;
                    margin-bottom:1rem;border:1.5px dashed rgba(28,26,23,.12)">
            <p style="font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
                      color:var(--ink-soft);margin-bottom:.5rem">Método de pago</p>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                <span style="background:#fff;border:1.5px solid var(--sand-dk);border-radius:6px;
                             padding:.3rem .7rem;font-size:.8rem;font-weight:500">💳 Tarjeta</span>
                <span style="background:#fff;border:1.5px solid var(--sand-dk);border-radius:6px;
                             padding:.3rem .7rem;font-size:.8rem;font-weight:500">🏦 Transferencia</span>
            </div>
        </div>

        <button onclick="confirmarPedido(this)" class="btn btn-primary"
                style="width:100%;justify-content:center;padding:.85rem;font-size:.95rem">
            ✓ Confirmar pedido
        </button>

        <p style="text-align:center;font-size:.75rem;color:var(--ink-soft);margin-top:.8rem">
            Al confirmar, aceptas los términos del servicio.
        </p>
    </div>

</div>

@push('styles')
<style>
@media(max-width:900px){
    .confirm-layout { grid-template-columns: 1fr !important; }
}
</style>
@endpush

@push('scripts')
<script>
function confirmarPedido(btn) {
    btn.disabled = true;
    btn.textContent = 'Procesando…';
    btn.style.opacity = '.7';
    setTimeout(() => {
        alert('✓ ¡Pedido realizado con éxito!\n\nGracias, {{ $usuario->name }}. Recibirás la confirmación pronto.');
        btn.disabled = false;
        btn.textContent = '✓ Confirmar pedido';
        btn.style.opacity = '1';
    }, 1200);
}
</script>
@endpush

@endsection
