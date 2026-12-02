<?php

namespace App\Services;

use App\Exceptions\StockInsuficienteException;
use App\Models\Movimiento;
use App\Models\Stock_Almacen;
use Illuminate\Support\Facades\DB;

class MovimientoStockService
{
    /**
     * Registra una entrada o una salida de stock.
     * La regla "no hay salida sin stock" vive solo aquí.
     */
    public function registrar($productoId, $almacenId, $tipo, $cantidad, $usuarioId)
    {
        return DB::transaction(function () use ($productoId, $almacenId, $tipo, $cantidad, $usuarioId) {
            // A: bloquea la fila hasta que termine la transacción
            $fila = Stock_Almacen::where('producto_id', $productoId)
                ->where('almacen_id', $almacenId)
                ->lockForUpdate()->first();

            if (! $fila) {
                $fila = Stock_Almacen::create([
                    'producto_id' => $productoId,
                    'almacen_id' => $almacenId,
                    'stock' => 0,
                ]);
            }

            // B: la regla
            if ($tipo == 'salida' && $cantidad > $fila->stock) {
                throw new StockInsuficienteException(
                    "Stock insuficiente: solo hay {$fila->stock} unidades.");
            }

            // C: suma si es entrada, resta si es salida, y guarda la fila
            if ($tipo == 'entrada') {
                $fila->stock = $fila->stock + $cantidad;
            } else {
                $fila->stock = $fila->stock - $cantidad;
            }
            $fila->save();

            return Movimiento::create([
                'producto_id' => $productoId,
                'almacen_id' => $almacenId,
                'usuario_id' => $usuarioId,
                'tipo_movimiento' => $tipo,
                'cantidad' => $cantidad,
            ]);
        });
    }
}