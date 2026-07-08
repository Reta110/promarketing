# Promarketing

Aplicación web construida con Laravel.

## Requisitos

- PHP 8.3+
- Composer
- Node.js y npm

## Instalación

1. Clona el repositorio e ingresa al directorio:

```bash
git clone <url-del-repositorio>
cd promarketing
```

2. Instala las dependencias de PHP:

```bash
composer install
```

3. Copia el archivo de entorno y genera la clave de la aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

4. Crea  y conectar la base de datos:

```bash
Modificar los datos conrrespondientes en el .env
```

5. Instala las dependencias de frontend y compila los assets:

```bash
npm install
npm run build
```

## Migraciones y seeders

Ejecuta las migraciones:

```bash
php artisan migrate
```

Luego carga los datos de prueba:

```bash
php artisan db:seed
```

O haz ambos en un solo comando:

```bash
php artisan migrate --seed
```

## Ejecutar el proyecto

```bash
php artisan serve
```

La aplicación estará disponible en [http://localhost:8000](http://localhost:8000).

## Usuarios de prueba

Después de correr los seeders, puedes iniciar sesión con:

| Rol           | Email                  | Contraseña |
|---------------|------------------------|------------|
| Administrador | admin@example.com      | password   |
| Moderador     | moderador@example.com  | password   |
| Jugador       | john@example.com       | password   |
| Jugador       | jane@example.com       | password   |
| Jugador       | mike@example.com       | password   |

El administrador y los usuarios con permiso **Puede crear jugadores** pueden registrar nuevos jugadores desde `/players` → **Nuevo jugador**.
