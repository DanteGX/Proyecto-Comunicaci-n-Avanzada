<?php
$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    exit('Falta portal/config.php. Copie config.example.php como config.php y configure sus credenciales locales.');
}

$config = require $configFile;
$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['database'], $config['charset']);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $cedula = trim($_POST['cedula'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $empresa = trim($_POST['empresa'] ?? '');
    $servicio = trim($_POST['servicio_interes'] ?? '');

    if ($nombre === '' || $apellido === '' || $cedula === '' || $correo === '') {
        $error = 'Complete los campos obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO clientes (nombre, apellido, cedula, correo, telefono, empresa, servicio_interes) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $apellido, $cedula, $correo, $telefono, $empresa, $servicio]);
        $mensaje = 'Registro almacenado correctamente.';
    }
}

$clientes = $pdo->query('SELECT id, nombre, apellido, cedula, correo, telefono, empresa, servicio_interes, fecha_registro FROM clientes ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clientes | Dante's Cocktails</title>
<link rel="stylesheet" href="css/estilos.css?v=20">
<style>
.clientes-page{width:min(1200px,calc(100% - 40px));margin:32px auto}.form-card,.table-card{background:#fff;border:1px solid #ddd;border-radius:14px;padding:28px;box-shadow:0 6px 20px rgba(0,0,0,.05);margin-bottom:22px}.form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}.campo{display:flex;flex-direction:column;gap:6px}.campo label{font-weight:700}.campo input,.campo select{padding:12px;border:1px solid #ccc;border-radius:7px;font:inherit}.campo-full{grid-column:1/-1}.alerta{padding:12px 14px;border-radius:7px;margin-bottom:16px}.ok{background:#e9f8ed;color:#16863b}.err{background:#fff0f1;color:#b9151c}.btn{display:inline-block;background:#e31b23;color:#fff;border:0;border-radius:7px;padding:12px 18px;font-weight:800;cursor:pointer}.volver{color:#e31b23;font-weight:800}.tabla-clientes{width:100%;border-collapse:collapse}.tabla-clientes th{background:#111;color:#fff}.tabla-clientes th,.tabla-clientes td{padding:11px;border-bottom:1px solid #eee;text-align:left;font-size:13px}@media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<header class="cabecera"><div class="cabecera-contenido"><div class="marca-dashboard"><img src="img/logo-dantes.png" class="logo-dashboard" alt="Dante's Cocktails"><div><p class="marca">DANTE'S COCKTAILS</p><h1>Gestión de clientes</h1><p class="subtitulo">Aplicación empresarial PHP + MariaDB</p></div></div><a class="boton-sitio" href="index.php">Volver al Dashboard</a></div></header>

<main class="clientes-page">
    <section class="form-card">
        <span class="etiqueta">REGISTRO</span><h2>Nuevo cliente / solicitud</h2>
        <?php if ($mensaje): ?><div class="alerta ok"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alerta err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="form-grid">
            <div class="campo"><label>Nombre *</label><input name="nombre" required></div>
            <div class="campo"><label>Apellido *</label><input name="apellido" required></div>
            <div class="campo"><label>Cédula *</label><input name="cedula" required></div>
            <div class="campo"><label>Correo *</label><input name="correo" type="email" required></div>
            <div class="campo"><label>Teléfono</label><input name="telefono"></div>
            <div class="campo"><label>Empresa / evento</label><input name="empresa"></div>
            <div class="campo campo-full"><label>Servicio de interés</label><select name="servicio_interes"><option value="Bartender para eventos">Bartender para eventos</option><option value="Barra de cócteles">Barra de cócteles</option><option value="Barra móvil">Barra móvil</option><option value="Menú personalizado">Menú personalizado</option></select></div>
            <div class="campo-full"><button class="btn" type="submit">Guardar registro</button></div>
        </form>
    </section>

    <section class="table-card">
        <span class="etiqueta">BASE DE DATOS</span><h2>Registros almacenados</h2>
        <div class="tabla-responsive"><table class="tabla-clientes"><thead><tr><th>ID</th><th>Cliente</th><th>Cédula</th><th>Correo</th><th>Teléfono</th><th>Servicio</th><th>Fecha</th></tr></thead><tbody>
        <?php foreach ($clientes as $c): ?>
            <tr><td><?= (int)$c['id'] ?></td><td><?= htmlspecialchars($c['nombre'].' '.$c['apellido']) ?></td><td><?= htmlspecialchars($c['cedula']) ?></td><td><?= htmlspecialchars($c['correo']) ?></td><td><?= htmlspecialchars($c['telefono'] ?? '') ?></td><td><?= htmlspecialchars($c['servicio_interes'] ?? '') ?></td><td><?= htmlspecialchars($c['fecha_registro']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$clientes): ?><tr><td colspan="7">No existen registros todavía.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>
</main>
</body>
</html>
