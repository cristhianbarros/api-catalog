# ADR 0001 – Estrategia de cache

## Contexto
Necesitamos mejorar la respuesta del catálogo de productos. Redis soporta tags de cache, pero no siempre está disponible en entornos limitados.

## Decisión
- Usar **Cache::tags** cuando Redis esté habilitado.
- Si el entorno no soporta tags, aplicar **versionado de claves** con un ULID que cambia al invalidar.

## Consecuencias
- Cache consistente y fácil de invalidar.
- Complejidad mínima añadida (gestión de `products:version`).
