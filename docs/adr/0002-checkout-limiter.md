# ADR 0002 – Rate limiting checkout

## Contexto
El endpoint `/checkout` puede ser abusado, afectando stock y estabilidad.

## Decisión
Configurar un rate limiter `checkout` en `AppServiceProvider`:
- 5 solicitudes por minuto.
- Identificación por `user_id` o `IP` cuando el usuario no está autenticado.

## Consecuencias
- Reduce riesgo de ataques/brute force.
- Usuarios legítimos protegidos contra flood.
