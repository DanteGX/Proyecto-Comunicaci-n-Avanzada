# Arquitectura implementada

```text
Cliente / Navegador
        |
        +--------------------------+
        |                          |
        v                          v
Apache :80                    WordPress :8080
Portal PICE                   Docker
PHP                           + WordPress
  |                           + MariaDB contenedor
  v
MariaDB nativa
Base novatech_portal
Tabla clientes

Administración: SSH :22
Telefonía IP: Issabel/Asterisk - SIP/PJSIP 5060/5066
Control de versiones: Git/GitHub
```

## Separación funcional

- **WordPress**: presencia comercial de Dante's Cocktails.
- **Portal PICE**: administración e infraestructura técnica.
- **Aplicación empresarial**: registro y consulta de clientes/reservas.
