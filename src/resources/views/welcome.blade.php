@extends('layouts.app')

@section('content')
    <div class="container text-center">
        <h1>¡Bienvenido a la API de [Nombre de la Aplicación]!</h1>
        <p>Esta API te permite interactuar con varios servicios. A continuación, puedes ver una lista de los principales endpoints disponibles:</p>

        <div class="mt-4">
            <h2>EndPoints de la API</h2>
            <ul class="list-unstyled">
                <li><strong>GET /api/products</strong> - Listar productos</li>
                <li><strong>GET /api/products/{id}</strong> - Ver detalles de un producto específico</li>
                <li><strong>POST /api/cart</strong> - Crear un carrito de compras</li>
                <li><strong>GET /api/cart</strong> - Ver el carrito actual</li>
                <li><strong>POST /api/cart/items</strong> - Agregar un producto al carrito</li>
                <li><strong>POST /api/checkout</strong> - Realizar el checkout (comprar)</li>
            </ul>
        </div>

        <div class="mt-4">
            <h2>¿Cómo interactuar con la API?</h2>
            <p>Para empezar a usar la API, puedes autenticarte utilizando tu cuenta o registrar una nueva. Asegúrate de que tienes un token de acceso válido para interactuar con los endpoints.</p>
            <ul class="list-unstyled">
                <li>Primero, regístrate o inicia sesión para obtener tu token de autenticación.</li>
                <li>Luego, puedes hacer solicitudes a los endpoints con el token en el encabezado `Authorization: Bearer [TOKEN]`.</li>
            </ul>
        </div>

        <div class="mt-4">
            <h2>Documentación</h2>
            <p>Si necesitas más detalles sobre cada endpoint, puedes consultar la <a href="{{ route('api.docs') }}">documentación completa de la API</a>.</p>
        </div>

        <div class="mt
