<?php

use App\Models\Product;
use Illuminate\Cache\TaggableStore;
use Illuminate\Support\Facades\Cache;

use function Pest\Laravel\getJson;

it('lists the first page of products (cursor + resource structure)', function () {
    // Arrange
    Product::factory()->count(40)->create();

    // Act + Assert
    getJson(route('products.index'))
    ->assertOk()
        ->assertJsonStructure([
            'data' => [[
                'id', 'sku', 'name', 'price_cents', 'currency', 'stock',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['path', 'per_page', 'next_cursor', 'prev_cursor'],
        ])
        ->assertJsonCount(15, 'data'); // primera página trae 15 items
});

it('paginates with cursor and does not repeat items across pages', function () {
    // Arrange
    Product::factory()->count(40)->create();

    // Pages 1
    $first = getJson(route('products.index'))
        ->assertOk()
        ->json();

    $nextUrl = data_get($first, 'links.next');
    expect($nextUrl)->not->toBeNull();

    // Extrae el cursor de la URL "next"
    $parts = parse_url($nextUrl);
    parse_str($parts['query'] ?? '', $q);
    $cursor = $q['cursor'] ?? null;
    expect($cursor)->not->toBeNull();

    // Page 2
    $second = getJson(route('products.index', ['cursor' => urlencode($cursor)]))
        ->assertOk()
        ->json();

    // No deben de repetirse IDs entre páginas
    $firstIds = array_column($first['data'], 'id');
    $secondIds = array_column($second['data'], 'id');
    expect(array_intersect($firstIds, $secondIds))->toBeEmpty();

});

it('serves a cached first page consistently (if cache tags are available)', function () {

    // ✅ Aquí la app YA está bootstrapped; ahora sí puedes usar Facades
    if (! (Cache::getStore() instanceof TaggableStore)) {
        // Opción Pest:
        test()->skip('Cache store without tags; skipping cache-specific assertion.');
        // (equivalente PHPUnit: $this->markTestSkipped('...');)
    }

    // Arrange
    Product::factory()->count(40)->create();

    // Act
    $firsData = getJson(route('products.index'))->assertOk()->json('data');
    $secondData = getJson(route('products.index'))->assertOk()->json('data');

    // Assert
    // Si hay cache por tags o versionado, dos lecturas seguidas deben de dar los mismos items
    expect($secondData)->toEqual($firsData);

});

it('lists products with cursor and caching', function () {
    // 1. Datos: 40 productos activos en BD
    Product::factory()->count(40)->create();

    // 2. LLamada: usa getJson() de Pest/Laravel (o $this->getJson())
    $json = getJson(route('products.index'));
    $json->assertOk()
        ->assertJsonStructure([
            'data' => [['id', 'sku', 'name', 'price_cents', 'currency', 'stock',
            ]],
        ])
        ->assertJsonCount(15, 'data');
});
