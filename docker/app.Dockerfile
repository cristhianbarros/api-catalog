# Usa una versión específica para asegurar compilaciones reproducibles.
FROM php:8.3-fpm-alpine

# Argumentos para el ID de usuario y grupo para evitar problemas de permisos con volúmenes.
# Puedes construirlos con: docker build --build-arg UID=$(id -u) --build-arg GID=$(id -g) .
ARG UID=1000
ARG GID=1000

# Instala las dependencias del sistema y las extensiones de PHP en una sola capa.
RUN apk add --no-cache \
        # Dependencias de tiempo de ejecución (necesarias en la imagen final)
        icu-libs \
        oniguruma \
        libzip \
        libpng \
    # Dependencias de compilación (solo necesarias para construir, luego se eliminan)
    # Se instalan como un paquete virtual llamado .build-deps
    && apk add --no-cache --virtual .build-deps \
     # Incluye autoconf, build-base, gcc, etc.
        $PHPIZE_DEPS \
        git \
        unzip \
        icu-dev \
        oniguruma-dev \
        libzip-dev \
        libpng-dev \
    # Instala extensiones desde PECL
    && pecl install redis pcov \
    # Habilita las extensiones de PECL
    && docker-php-ext-enable redis pcov \
    # Instala las extensiones de PHP incluidas
    # El flag -j$(nproc) acelera la compilación usando todos los cores de la CPU
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        intl \
        gd \
        zip \
        opcache \
    # --- Limpieza ---
    # Elimina el paquete virtual con todas las dependencias de compilación
    && apk del .build-deps

# Copia Composer desde su imagen oficial (método recomendado)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crea el grupo y el usuario de la aplicación con los IDs especificados
RUN addgroup -g ${GID} app && \
    adduser -G app -g app -s /bin/sh -D -u ${UID} app

# Establece el directorio de trabajo
WORKDIR /var/www/html

# Cambia al usuario no-root
USER app

# Expone el puerto por defecto de FPM y define el comando de inicio
EXPOSE 9000
CMD ["php-fpm"]
