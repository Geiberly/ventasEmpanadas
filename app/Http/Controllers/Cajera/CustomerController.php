<?php

namespace App\Http\Controllers\Cajera;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Devuelve una lista de todos los clientes para el modal de búsqueda.
     * Esta es la nueva función requerida para la ruta 'cajera.customers.list'.
     */
    public function list(): JsonResponse
    {
        // Obtenemos todos los clientes. Para optimizar, seleccionamos solo las columnas necesarias.
        $customers = Customer::select(
            'id',
            'name',
            'document_type',
            'document_number',
            'phone',
            'address',
            'email'
        )->get();

        // Devolvemos los clientes en el formato JSON que espera el frontend.
        return response()->json([
            'customers' => $customers
        ]);
    }

    /**
     * Busca un cliente específico por su documento.
     * (Tu función original - sin cambios).
     */
    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:V,E,J,P,G'],
            'number' => ['required', 'string', 'max:30', 'regex:/^[0-9A-Za-z]+$/'],
        ]);

        $type = strtoupper($validated['type']);
        $number = strtoupper($validated['number']);

        $customer = Customer::query()
            ->where('document_type', $type)
            ->where('document_number', $number)
            ->first();

        if (!$customer) {
            return response()->json(['found' => false], 404);
        }

        // El frontend está preparado para recibir el objeto completo del cliente.
        // Envolverlo en una clave 'customer' es una buena práctica.
        return response()->json([
            'found' => true,
            'customer' => $customer
        ]);
    }
}

