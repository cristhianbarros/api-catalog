# 🛒 Laravel 12 – API Catálogo & Carrito

[![CI](https://github.com/<ORG>/<REPO>/actions/workflows/ci.yml/badge.svg)](https://github.com/<ORG>/<REPO>/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/<ORG>/<REPO>/branch/main/graph/badge.svg)](https://codecov.io/gh/<ORG>/<REPO>)

API moderna en **Laravel 12** que expone un catálogo de productos, gestión de carrito de compras y proceso de checkout.  
Optimizada para desarrollo en contenedores (Docker + WSL2), con Redis para cache/colas y cobertura de pruebas ≥80%.

---

## 🚀 Stack

- **Framework:** Laravel 12 (PHP 8.3, PHP-FPM)  
- **Infra:** Nginx, MySQL 8, Redis 7, Mailhog (dev/test)  
- **Contenedores:** Docker Compose (multi-service)  
- **Testing:** Pest + PHPUnit, cobertura ≥80%  
- **Code Quality:** PHPStan (Larastan 3), Pint, Rector  
- **CI/CD:** GitHub Actions + Codecov/Sonar + GHCR (multi-stage build)

---

## 📂 Estructura clave

```
.
├── docker/              # Dockerfiles y configs (nginx.conf, app.Dockerfile)
├── src/                 # Código fuente Laravel
├── tests/               # Tests de integración/feature (Pest)
├── compose.yml          # Stack de servicios (app, web, db, redis, mailhog)
├── Makefile             # Comandos dev/CI
└── docs/                # Documentación (ADR, API, contribución)
```

---

## ⚙️ Configuración local

Requisitos:  
- Docker + Docker Compose  
- PHP 8.3 (opcional para correr fuera de contenedor)  
- WSL2 recomendado en Windows (`/home/usuario`, no `/mnt/c`)  

### 1. Clonar y configurar entorno
```bash
git clone https://github.com/<ORG>/<REPO>.git
cd <REPO>
cp .env.example .env
```

### 2. Levantar servicios
```bash
make up
```

### 3. Migraciones y seeders
```bash
make seed
```

### 4. Probar endpoints
- Catálogo: `GET http://localhost:8080/api/products`  
- Agregar al carrito: `POST /api/cart-items`  
- Checkout: `POST /api/checkout`

### 5. Ver correos en Mailhog
- UI en `http://localhost:8025`

---

## 🧪 Testing

Ejecutar suite completa (Pest + cobertura ≥80%):

```bash
make test
```

Ejemplos de asserts:
```php
Event::fake();
Mail::fake();

$this->actingAs($user)->postJson('/api/checkout')->assertCreated();

Event::assertDispatched(OrderPlaced::class);
Mail::assertSent(OrderConfirmationMail::class);
```

Más info en [`tests/Feature`](tests/Feature).

---

## 🔐 Features destacadas

- **Rate limiter personalizado** en checkout (5 req/min por usuario o IP).  
- **Control transaccional** en carrito (`lockForUpdate` evita overselling).  
- **Checkout idempotente:** valida carrito vacío → `422 "Empty cart"`.  
- **Cache de catálogo:** con Redis tags o versionado de claves.  
- **Mailable moderno**: `OrderConfirmationMail` con vista Blade.  

---

## 🛠️ Comandos útiles

```bash
make up          # Levantar stack
make down        # Bajar stack
make sh          # Entrar al contenedor app
make artisan route:list   # Artisan commands
make test        # Ejecutar tests con cobertura
make stan        # PHPStan / Larastan
make pint        # Pint (formato)
make docs        # Generar docs API (Scribe)
make clear       # Limpiar caches Laravel
```

---

## 📖 Documentación

- [ADR 0001 – Estrategia de cache](docs/adr/0001-caching.md)  
- [ADR 0002 – Rate limiting checkout](docs/adr/0002-checkout-limiter.md)  
- [ADR 0003 – Testing strategy](docs/adr/0003-testing-strategy.md)  
- [API Reference](docs/api) *(generada con Scribe)*

---

## 🔄 CI/CD

- **Lint:** Pint (estilo consistente)  
- **Static Analysis:** PHPStan/Larastan nivel definido  
- **Tests:** Pest con cobertura ≥80%  
- **Docker build:** multi-stage + push automático a GHCR  
- **Coverage Reports:** Codecov / Sonar  

Pipeline configurado en [`.github/workflows/ci.yml`](.github/workflows/ci.yml).

---

## 🤝 Contribución

Ver [CONTRIBUTING.md](CONTRIBUTING.md).  
Pull Requests deben cumplir checklist:  
- [ ] Tests pasan (Pest)  
- [ ] Cobertura ≥80%  
- [ ] PHPStan sin errores  
- [ ] Pint sin diffs  

---

## 📜 Licencia

Este proyecto está bajo la [MIT License](LICENSE).
