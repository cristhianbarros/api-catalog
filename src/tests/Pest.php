<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

// Bootstrap de Laravel para los test de Feature
uses(Tests\TestCase::class)->in('Feature', 'Unit');
// BD limpia por test (opcional pero recomendado)
uses(RefreshDatabase::class)->in('Feature', 'Unit');
