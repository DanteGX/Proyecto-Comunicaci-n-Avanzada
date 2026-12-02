<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Dante's Cocktails</title>
    <link rel="stylesheet" href="css/estilos.css?v=20">
</head>
<body>
<header class="cabecera">
    <div class="cabecera-contenido">
        <div class="marca-dashboard">
            <img src="img/logo-dantes.png" alt="Dante's Cocktails" class="logo-dashboard">
            <div>
                <p class="marca">DANTE'S COCKTAILS</p>
                <h1>Panel de Administración</h1>
                <p class="subtitulo">Gestión, infraestructura y servicios digitales</p>
            </div>
        </div>
        <div class="cabecera-acciones">
            <a href="http://10.10.10.130:8080/" class="boton-sitio">Ver sitio web</a>
            <div class="estado-sistema"><span class="punto-activo"></span>Sistema operativo</div>
        </div>
    </div>
</header>

<section class="metricas-principales">
    <div class="metrica"><span class="metrica-titulo">Servicios activos</span><strong>7</strong><small>Infraestructura disponible</small></div>
    <div class="metrica"><span class="metrica-titulo">Contenedores</span><strong>2</strong><small>Docker activos</small></div>
    <div class="metrica"><span class="metrica-titulo">Base de datos</span><strong>Activa</strong><small>MariaDB</small></div>
    <div class="metrica"><span class="metrica-titulo">Estado general</span><strong class="texto-operativo">Operativo</strong><small>Plataforma disponible</small></div>
</section>

<section class="seccion-principal">
    <div class="encabezado-seccion">
        <div><span class="etiqueta">GESTIÓN</span><h2>Dante's Cocktails</h2></div>
        <p>Administración de clientes, contenido, reservas y servicios tecnológicos de la plataforma.</p>
    </div>

    <div class="contenedor">
        <section class="tarjeta tarjeta-destacada">
            <div class="tarjeta-superior"><span class="icono">CL</span><span class="estado estado-ok">Activo</span></div>
            <h3>Clientes</h3><p>Registro y consulta de clientes mediante PHP y MariaDB.</p>
            <a href="clientes.php" class="boton-modulo">Gestionar clientes</a>
        </section>

        <section class="tarjeta">
            <div class="tarjeta-superior"><span class="icono">RS</span><span class="estado estado-ok">Activo</span></div>
            <h3>Reservas</h3><p>Solicitudes y datos registrados desde Dante's Cocktails.</p>
            <a href="clientes.php" class="boton-modulo">Ver registros</a>
        </section>

        <section class="tarjeta">
            <div class="tarjeta-superior"><span class="icono">WP</span><span class="estado estado-ok">Activo</span></div>
            <h3>Sitio WordPress</h3><p>Página comercial, servicios, cócteles, reservas y contacto.</p>
            <a href="http://10.10.10.130:8080/" class="boton-modulo">Abrir sitio</a>
        </section>

        <section class="tarjeta">
            <div class="tarjeta-superior"><span class="icono">DB</span><span class="estado estado-ok">Activo</span></div>
            <h3>Base de datos</h3><p>MariaDB para almacenamiento de clientes y registros de la plataforma.</p>
        </section>

        <section class="tarjeta">
            <div class="tarjeta-superior"><span class="icono">DK</span><span class="estado estado-ok">Activo</span></div>
            <h3>Docker</h3><p>Contenedores utilizados para WordPress y servicios asociados.</p>
        </section>

        <section class="tarjeta">
            <div class="tarjeta-superior"><span class="icono">GT</span><span class="estado estado-ok">Activo</span></div>
            <h3>Control de versiones</h3><p>Gestión y respaldo del proyecto mediante Git.</p>
        </section>
    </div>
</section>

<section class="panel-general">
    <section class="panel-info">
        <div class="titulo-panel"><div><span class="etiqueta">INFRAESTRUCTURA</span><h2>Estado del servidor</h2></div><span class="badge-operativo">● Operativo</span></div>
        <div class="resumen-grid">
            <div class="dato"><span>Sistema operativo</span><strong>Rocky Linux 8.10</strong></div>
            <div class="dato"><span>Dirección administrativa</span><strong>10.10.10.130</strong></div>
            <div class="dato"><span>Servidor web</span><strong>Apache HTTP Server</strong></div>
            <div class="dato"><span>Backend</span><strong>PHP</strong></div>
            <div class="dato"><span>Base de datos</span><strong>MariaDB</strong></div>
            <div class="dato"><span>Contenedores</span><strong>Docker Compose</strong></div>
        </div>
    </section>

    <section class="panel-tabla">
        <div class="titulo-panel"><div><span class="etiqueta">MONITOREO</span><h2>Servicios de la plataforma</h2></div></div>
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Servicio</th><th>Tecnología</th><th>Puerto</th><th>Estado</th></tr></thead>
                <tbody>
                    <tr><td>Acceso remoto</td><td>OpenSSH</td><td>22</td><td><span class="estado estado-ok">Activo</span></td></tr>
                    <tr><td>Portal administrativo</td><td>Apache + PHP</td><td>80</td><td><span class="estado estado-ok">Activo</span></td></tr>
                    <tr><td>Dante's Cocktails</td><td>WordPress + Docker</td><td>8080</td><td><span class="estado estado-ok">Activo</span></td></tr>
                    <tr><td>Clientes</td><td>PHP + MariaDB</td><td>3306</td><td><span class="estado estado-ok">Activo</span></td></tr>
                    <tr><td>Contenedores</td><td>Docker</td><td>Interno</td><td><span class="estado estado-ok">Activo</span></td></tr>
                    <tr><td>Telefonía IP</td><td>Issabel / Asterisk</td><td>5060 / 5066</td><td><span class="estado estado-info">Implementado</span></td></tr>
                    <tr><td>Control de versiones</td><td>Git</td><td>—</td><td><span class="estado estado-ok">Activo</span></td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel-tecnologias">
        <div class="titulo-panel"><div><span class="etiqueta">PROYECTO INTEGRADOR</span><h2>Tecnologías implementadas</h2></div></div>
        <div class="tecnologias-grid">
            <div class="tecnologia"><span>OS</span><div><strong>Rocky Linux</strong><small>Servidor principal</small></div></div>
            <div class="tecnologia"><span>WEB</span><div><strong>Apache</strong><small>Servidor HTTP</small></div></div>
            <div class="tecnologia"><span>PHP</span><div><strong>PHP</strong><small>Aplicación web</small></div></div>
            <div class="tecnologia"><span>DB</span><div><strong>MariaDB</strong><small>Base de datos</small></div></div>
            <div class="tecnologia"><span>DK</span><div><strong>Docker</strong><small>Contenedores</small></div></div>
            <div class="tecnologia"><span>WP</span><div><strong>WordPress</strong><small>Sitio comercial</small></div></div>
            <div class="tecnologia"><span>GT</span><div><strong>Git</strong><small>Control de versiones</small></div></div>
            <div class="tecnologia"><span>IP</span><div><strong>Issabel / Asterisk</strong><small>Telefonía IP</small></div></div>
        </div>
    </section>

    <section class="panel-clientes">
        <div class="titulo-panel"><div><span class="etiqueta">BASE DE DATOS</span><h2>Gestión de clientes</h2></div></div>
        <div class="clientes-resumen">
            <div>
                <h3>Sistema PHP + MariaDB</h3>
                <p>Los datos registrados mediante el formulario web son almacenados en la base de datos independiente utilizada durante la práctica.</p>
                <div class="datos-base"><span>Base: <strong>novatech_portal</strong></span><span>Tabla: <strong>clientes</strong></span></div>
            </div>
            <div class="accion-clientes"><a href="clientes.php" class="boton-clientes">Gestionar clientes</a></div>
        </div>
    </section>
</section>

<section class="acciones-finales">
    <a href="http://10.10.10.130:8080/" class="boton-regreso">← Volver a Dante's Cocktails</a>
    <a href="clientes.php" class="boton-clientes-secundario">Abrir clientes</a>
</section>

<footer>
    <div class="footer-contenido">
        <div class="footer-marca"><img src="img/logo-dantes.png" alt="Dante's Cocktails"><div><strong>Dante's Cocktails</strong><p>Bartender & Cocktail Experience</p></div></div>
        <div><small>Proyecto académico · Rocky Linux · Apache · PHP · MariaDB · Docker · WordPress · Git · Issabel</small></div>
    </div>
</footer>
</body>
</html>
