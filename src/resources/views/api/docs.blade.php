@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Documentación de la API</h1>
        <p>Bienvenido a la documentación de la API. A continuación, verás los endpoints disponibles, así como los métodos HTTP que se usan, los parámetros requeridos y las respuestas que se generan.</p>

        <h2>Version: 1.0</h2>
        <p>Descripción: API para listar productos, añadirlos al carrito de compras y realizar el checkout de la orden.</p>

        <h3>EndPoints</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Método</th>
                    <th>URL</th>
                    <th>Descripción</th>
                    <th>Respuesta</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>GET</td>
                    <td>/api/products</td>
                    <td>Lista todos los productos</td>
                    <td>200 OK - Un array de productos (JSON)</td>
                </tr>
                <tr>
                    <td>POST</td>
                    <td>/api/cart/items</td>
                    <td>Crea un nuevo carrito de compras con el producto añadido</td>
                    <td>201 Created - Detalles del carrito creado</td>
                </tr>
                <tr>
                    <td>DELETE</td>
                    <td>/api/cart/items/:product</td>
                    <td>Elimina el producto seleccionado del carrito de compras</td>
                    <td>204 Sin Contenido</td>
                </tr>
                <tr>
                    <td>POST</td>
                    <td>/api/checkout</td>
                    <td>Realiza el checkout del carrito</td>
                    <td>201 Created - Retorna el número de orden</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
