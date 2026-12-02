# Dante's Cocktails - PICE

Proyecto Integrador Final de **Comunicaciones Avanzadas**.

La plataforma integra un sitio corporativo en WordPress con un portal técnico desarrollado en PHP, MariaDB y Apache sobre Rocky Linux, además de Docker, Git y telefonía IP con Issabel/Asterisk.

## Arquitectura

- **Servidor:** Rocky Linux 8.10
- **Portal técnico:** Apache + PHP
- **Aplicación empresarial:** Gestión de clientes/reservas con PHP + MariaDB
- **Sitio corporativo:** WordPress en Docker
- **Control de versiones:** Git/GitHub
- **Telefonía IP:** Issabel / Asterisk
- **Administración remota:** OpenSSH

## URLs usadas en el laboratorio

- Portal PICE: `http://10.10.10.130/portal/`
- WordPress: `http://10.10.10.130:8080/`

> La dirección IP pertenece al entorno de laboratorio y puede cambiar en otra red.

## Estructura

```text
.
├── portal/
│   ├── index.php
│   ├── clientes.php
│   ├── config.example.php
│   ├── css/estilos.css
│   └── img/logo-dantes.png
├── database/schema.sql
├── docker/docker-compose.yml
├── docker/.env.example
├── scripts/estado_servidor.sh
└── docs/arquitectura.md
```

## Configuración del módulo PHP/MariaDB

1. Crear la base con `database/schema.sql`.
2. Copiar:

```bash
cp portal/config.example.php portal/config.php
```

3. Editar `portal/config.php` con las credenciales **locales** del servidor.
4. No subir `config.php` a GitHub; está incluido en `.gitignore`.

## WordPress con Docker

```bash
cd docker
cp .env.example .env
# Editar .env con contraseñas locales

docker compose up -d
```

## Verificación rápida

```bash
sudo systemctl status httpd mariadb sshd
sudo ss -lntup
cd docker && docker compose ps
```

## Autores

Jorge Santiago Eugenio Arroyo y Kelvin Sivinta.

Proyecto académico - Universidad Técnica de Ambato.
