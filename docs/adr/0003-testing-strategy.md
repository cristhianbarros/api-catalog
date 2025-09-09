# ADR 0003 – Testing strategy

## Contexto
Necesitamos validar eventos, correos y lógica de carrito/checkout con consistencia.

## Decisión
- Usar Pest como framework de pruebas.
- Enviar correos con `Mail::fake()` y eventos con `Event::fake()`.
- Evitar usar Facades en top-level para no romper el kernel de testing.

## Consecuencias
- Tests más predecibles y aislados.
- Cobertura mínima requerida: 80%.
