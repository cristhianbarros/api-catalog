<?php

use Illuminate\Testing\TestResponse;
use function Pest\Laravel\get;

// Test para la versión HTML de la documentación
it('it shows the documentation in HTML', function() {
    /** @var TestResponse $response */
    $response = get(route('api.docs'));

    $response->assertOk();
    $response->assertViewIs('api.docs');
    $response->assertSee('Documentación de la API');
});

it('it show the documentation in JSON', function() {
    /** @var TestResponse $response */
    $response = get(route('api.docs.json'));

    $response->assertOk();
    $response->assertJsonStructure([
        'version',
        'description',
        'endpoints' => [
            '*' => [
                'method',
                'url',
                'description',
                'parameters',
                'response' => [
                    'status',
                    'body',
                ],
            ],
        ],
    ]);

    // Validar que al menos un endpoint esperado exista
    $data = $response->json();
    expect($data['endpoints'][0]['method'])->toBe('GET');
});
