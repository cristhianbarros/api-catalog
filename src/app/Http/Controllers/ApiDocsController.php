<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{
    /**
     * Muestra la documentación de la API en formato HTML.
     *
     * @return \Illuminate\View\View
     */
    public function showHtml()
    {
        return view('api.docs');
    }

    /**
     * Muestra la documentación de la API en formato JSON (para desarrolladores).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function showJson()
    {
        $apiDocumentation = [
            'version' => '1.0',
            'description' => 'API de ejemplo para gestionar productos, carritos y pagos.',
            'endpoints' => [
                [
                    'method' => 'GET',
                    'url' => '/api/products',
                    'description' => 'Lista todos los productos.',
                    'parameters' => [],
                    'response' => [
                        'status' => '200 OK',
                        'body' => 'Un array de productos con los campos id, nombre, precio, stock, etc.'
                    ]
                ],
                [
                    'method' => 'GET',
                    'url' => '/api/products/{id}',
                    'description' => 'Obtiene un producto específico por ID.',
                    'parameters' => [
                        '{id}' => 'ID del producto.'
                    ],
                    'response' => [
                        'status' => '200 OK',
                        'body' => 'Un objeto producto con los detalles completos.'
                    ]
                ],
                [
                    'method' => 'POST',
                    'url' => '/api/cart',
                    'description' => 'Crea un nuevo carrito de compras.',
                    'parameters' => [
                        'user_id' => 'ID del usuario para asociar el carrito.'
                    ],
                    'response' => [
                        'status' => '201 Created',
                        'body' => 'Detalles del carrito recién creado.'
                    ]
                ],
                [
                    'method' => 'POST',
                    'url' => '/api/checkout',
                    'description' => 'Realiza el checkout del carrito.',
                    'parameters' => [
                        'cart_id' => 'ID del carrito para realizar el pago.'
                    ],
                    'response' => [
                        'status' => '200 OK',
                        'body' => 'Confirmación de pago y detalles de la orden.'
                    ]
                ],
            ]
        ];

        return response()->json($apiDocumentation);
    }
}
