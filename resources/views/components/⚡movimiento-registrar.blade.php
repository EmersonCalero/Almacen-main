<?php

use App\Exceptions\StockInsuficienteException;
use App\Models\Almacen;
use App\Models\Producto;
use App\Services\MovimientoStockService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

new class extends Component
{
    public $producto_id = '';
    public $almacen_id = '';
    public $tipo = 'entrada';
    public $cantidad = '';

    // Las 4 reglas: cantidad 0 no es válida (min:1)
    protected $rules = [
        'producto_id' => 'required|exists:productos,id',
        'almacen_id' => 'required|exists:almacenes,id',
        'tipo' => 'required|in:entrada,salida',
        'cantidad' => 'required|integer|min:1',
    ];

    protected $messages = [
        'producto_id.required' => 'Elige un producto.',
        'producto_id.exists' => 'El producto no existe.',
        'almacen_id.required' => 'Elige un almacén.',
        'almacen_id.exists' => 'El almacén no existe.',
        'tipo.required' => 'Elige el tipo de movimiento.',
        'tipo.in' => 'El tipo debe ser entrada o salida.',
        'cantidad.required' => 'La cantidad es obligatoria.',
        'cantidad.integer' => 'La cantidad debe ser un número entero.',
        'cantidad.min' => 'La cantidad debe ser mayor que cero.',
    ];

    public function guardar(MovimientoStockService $servicio)
    {
        // Matriz de roles: admin y almacenero registran movimientos
        Gate::authorize('registrar-movimiento');

        $this->validate();

        try {
            // Los 5 argumentos en el orden del Service
            $servicio->registrar(
                $this->producto_id,
                $this->almacen_id,
                $this->tipo,
                $this->cantidad,
                auth()->id(),
            );
            session()->flash('ok', 'Movimiento registrado.');
            $this->reset('cantidad');
            // Avisa al kardex que vuelva a calcular el saldo
            $this->dispatch('movimiento-registrado');
        } catch (StockInsuficienteException $e) {
            // El error junto al campo cantidad
            $this->addError('cantidad', $e->getMessage());
        }
    }

    public function with(): array
    {
        return [
            'productos' => Producto::orderBy('nombre')->get(['id', 'codigo', 'nombre']),
            'almacenes' => Almacen::orderBy('nombre')->get(),
        ];
    }
};
?>

<div class="bg-white rounded-xl shadow p-5 ml-4">
    <h2 class="text-lg font-bold mb-4">Registrar movimiento</h2>

    @if (session('ok'))
        <p class="mb-4 rounded bg-green-100 px-3 py-2 text-green-700">{{ session('ok') }}</p>
    @endif

    <form wire:submit="guardar" class="space-y-4">
        <div>
            <label class="block text-sm font-medium">Producto</label>
            <select wire:model="producto_id" class="border rounded px-3 py-2 w-full">
                <option value="">-- Producto --</option>
                @foreach ($productos as $p)
                    <option value="{{ $p->id }}">{{ $p->codigo }} - {{ $p->nombre }}</option>
                @endforeach
            </select>
            @error('producto_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Almacén</label>
            <select wire:model="almacen_id" class="border rounded px-3 py-2 w-full">
                <option value="">-- Almacén --</option>
                @foreach ($almacenes as $a)
                    <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                @endforeach
            </select>
            @error('almacen_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Tipo</label>
            <select wire:model="tipo" class="border rounded px-3 py-2 w-full">
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
            </select>
            @error('tipo') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Cantidad</label>
            <input type="number" wire:model="cantidad" class="border rounded px-3 py-2 w-full">
            @error('cantidad') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        {{-- wire:loading.attr="disabled": evita registrar dos veces con doble clic --}}
        <button type="submit" wire:loading.attr="disabled"
            class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700 disabled:opacity-50">Registrar</button>
    </form>
</div>