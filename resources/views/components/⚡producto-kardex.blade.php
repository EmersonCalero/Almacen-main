<?php

use App\Models\Almacen;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Stock_Almacen;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public $producto_id = '';
    public $almacen_id = '';

    // El formulario avisa que registró un movimiento: se vuelve a pintar el kardex
    #[On('movimiento-registrado')]
    public function refrescar()
    {
    }

    public function with(): array
    {
        $movimientos = [];
        $stockActual = null;

        // Sin el if, la tabla traería los movimientos de todos los productos
        if ($this->producto_id && $this->almacen_id) {
            $movimientos = Movimiento::where('producto_id', $this->producto_id)
                ->where('almacen_id', $this->almacen_id)
                ->orderBy('created_at')   // en orden de fecha
                ->orderBy('id')
                ->get();

            $stockActual = Stock_Almacen::where('producto_id', $this->producto_id)
                ->where('almacen_id', $this->almacen_id)
                ->value('stock');
        }

        return [
            'productos' => Producto::orderBy('nombre')->get(['id', 'codigo', 'nombre']),
            'almacenes' => Almacen::orderBy('nombre')->get(),
            'movimientos' => $movimientos,
            'stockActual' => $stockActual,
        ];
    }
};
?>

<div class="bg-white rounded-xl shadow p-5">
    <h2 class="text-lg font-bold mb-4">Kardex</h2>

    <div class="grid gap-4 md:grid-cols-2 mb-4">
        <select wire:model.live="producto_id" class="border rounded px-3 py-2 w-full">
            <option value="">-- Producto --</option>
            @foreach ($productos as $p)
                <option value="{{ $p->id }}">{{ $p->codigo }} - {{ $p->nombre }}</option>
            @endforeach
        </select>

        <select wire:model.live="almacen_id" class="border rounded px-3 py-2 w-full">
            <option value="">-- Almacén --</option>
            @foreach ($almacenes as $a)
                <option value="{{ $a->id }}">{{ $a->nombre }}</option>
            @endforeach
        </select>
    </div>

    @php $saldo = 0; @endphp
    <table class="w-full text-sm text-left border-collapse">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Fecha</th>
                <th class="p-2">Tipo</th>
                <th class="p-2 text-right">Cantidad</th>
                <th class="p-2 text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movimientos as $m)
                @php
                    if ($m->tipo_movimiento == 'entrada') {
                        $saldo = $saldo + $m->cantidad;
                    } else {
                        $saldo = $saldo - $m->cantidad;
                    }
                @endphp
                <tr class="border-b">
                    <td class="p-2">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-2">{{ $m->tipo_movimiento }}</td>
                    <td class="p-2 text-right">{{ $m->cantidad }}</td>
                    <td class="p-2 text-right">{{ $saldo }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">Elige producto y almacén</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($producto_id && $almacen_id)
        {{-- Para comparar: ¿el último saldo coincide con stock__almacen? --}}
        <p class="text-sm text-gray-600 mt-3">
            Stock en stock__almacen: <strong>{{ $stockActual ?? 0 }}</strong>
        </p>
    @endif
</div>