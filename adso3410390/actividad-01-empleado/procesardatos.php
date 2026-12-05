<?php
require_once __DIR__ . '/clases/Empleado.class.php';

function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$errores = array();
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$sueldo = isset($_POST['sueldo']) ? $_POST['sueldo'] : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$fecha = isset($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : '';
$peso = isset($_POST['peso']) ? $_POST['peso'] : '';
$altura = isset($_POST['altura']) ? $_POST['altura'] : '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errores[] = 'Abre el formulario y envía los datos para continuar.';
}
if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
if (!is_numeric($sueldo) || (float) $sueldo < 0) $errores[] = 'Ingresa un sueldo válido.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'Ingresa un correo electrónico válido.';
$fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha || $fecha > date('Y-m-d')) $errores[] = 'Ingresa una fecha de nacimiento válida.';
if (!is_numeric($peso) || (float) $peso <= 0) $errores[] = 'Ingresa un peso mayor que cero.';
if (!is_numeric($altura) || (float) $altura <= 0) $errores[] = 'Ingresa una altura mayor que cero.';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado · Empleado</title>
    <style>
        :root{font-family:Arial,sans-serif;color:#18332d;background:#f3f7f4}*{box-sizing:border-box}body{margin:0;padding:40px 18px}.panel{max-width:760px;margin:auto;background:white;padding:34px;border-radius:18px;box-shadow:0 14px 40px #16382a12}h1,h2{margin:5px 0 14px}.eyebrow{color:#16815b;text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;font-weight:bold}.datos{margin:18px 0}.datos div{display:flex;justify-content:space-between;gap:18px;padding:12px 0;border-bottom:1px solid #e5eee9}.datos dt{color:#526760}.datos dd{margin:0;font-weight:bold;text-align:right}.aviso{padding:13px;border-radius:9px;line-height:1.45}.correcto{background:#e8f7ef;color:#176c4d}.alerta{background:#fff2df;color:#895314}.error{background:#fff0ee;color:#992f24}a{color:#176c4d;font-weight:bold}
    </style>
</head>
<body><main class="panel">
    <?php if ($errores): ?>
        <p class="eyebrow">Revisa el formulario</p><h1>No se pudo procesar el empleado</h1>
        <?php foreach ($errores as $error): ?><p class="aviso error"><?= escapar($error) ?></p><?php endforeach; ?>
    <?php else: ?>
        <?php
        $empleado = new Empleado();
        $empleado->inicializar($nombre, $sueldo, $email, $fecha, $peso, $altura);
        $empleado->imprimir();
        ?>
    <?php endif; ?>
    <p><a href="index.php">← Volver al formulario</a></p>
</main></body>
</html>
