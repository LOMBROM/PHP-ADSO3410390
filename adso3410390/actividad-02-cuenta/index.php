<?php
session_start();
require_once __DIR__ . '/clases/Cuenta.class.php';

if (!isset($_SESSION['cuenta_unica'])) $_SESSION['cuenta_unica'] = null;
if (!isset($_SESSION['destinos'])) $_SESSION['destinos'] = array();
$mensaje = isset($_SESSION['mensaje']) ? $_SESSION['mensaje'] : '';
unset($_SESSION['mensaje']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = isset($_POST['accion']) ? $_POST['accion'] : '';
    if ($accion === 'reiniciar') {
        unset($_SESSION['cuenta_unica'], $_SESSION['destinos']);
        $_SESSION['mensaje'] = 'La práctica se reinició.';
    } elseif ($accion === 'crear') {
        $numero = trim(isset($_POST['numero']) ? $_POST['numero'] : '');
        $titular = trim(isset($_POST['titular']) ? $_POST['titular'] : '');
        $saldo = isset($_POST['saldo_inicial']) ? $_POST['saldo_inicial'] : '';
        $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
        if ($numero === '' || $titular === '' || !is_numeric($saldo) || (float) $saldo < 0 || !in_array($tipo, array('Ahorros', 'Corriente'), true)) {
            $_SESSION['mensaje'] = 'Revisa los datos de la cuenta. El saldo inicial no puede ser negativo.';
        } else {
            $_SESSION['cuenta_unica'] = new Cuenta($numero, $titular, $saldo, $tipo);
            $_SESSION['destinos'] = array();
            $_SESSION['mensaje'] = 'Cuenta creada correctamente.';
        }
    } elseif ($_SESSION['cuenta_unica'] instanceof Cuenta) {
        $cuenta = $_SESSION['cuenta_unica'];
        $monto = isset($_POST['monto']) ? $_POST['monto'] : '';
        $ok = false;
        if ($accion === 'ingresar') $ok = $cuenta->ingresar($monto);
        if ($accion === 'retirar') $ok = $cuenta->retirar($monto);
        if ($accion === 'factura') $ok = $cuenta->pagarFactura($monto);
        if ($accion === 'transferir') {
            $numeroDestino = trim(isset($_POST['numero_destino']) ? $_POST['numero_destino'] : '');
            $nombreDestino = trim(isset($_POST['nombre_destino']) ? $_POST['nombre_destino'] : '');
            if ($numeroDestino !== '' && $numeroDestino !== $cuenta->getNumero() && $nombreDestino !== '') {
                if (!isset($_SESSION['destinos'][$numeroDestino])) {
                    $_SESSION['destinos'][$numeroDestino] = new Cuenta($numeroDestino, $nombreDestino, 0, 'Destino de transferencia');
                }
                $ok = $cuenta->transferir($_SESSION['destinos'][$numeroDestino], $monto);
            }
        }
        $_SESSION['mensaje'] = $ok ? 'Transacción realizada correctamente.' : 'No se pudo realizar. Revisa el monto, el saldo disponible y los datos del destino.';
    } else {
        $_SESSION['mensaje'] = 'Primero crea la cuenta para usar las transacciones.';
    }
    header('Location: index.php');
    exit;
}

function h($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
function pesos($valor) { return '$' . number_format((float) $valor, 0, ',', '.'); }
$cuenta = $_SESSION['cuenta_unica'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actividad 02 · Cuenta</title>
    <style>
        :root{font-family:Arial,sans-serif;color:#19352e;background:#f2f6f4}*{box-sizing:border-box}body{margin:0;padding:34px 16px}.wrap{max-width:1050px;margin:auto}.top{margin-bottom:24px}.eyebrow{color:#16815b;text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;font-weight:bold}.top h1{font-size:clamp(1.8rem,5vw,2.6rem);margin:7px 0}.top p,.muted{color:#60716b;line-height:1.5}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.card{background:#fff;border-radius:15px;padding:22px;box-shadow:0 10px 28px #15342a0c}.card h2{margin:0 0 15px;font-size:1.15rem}.account{grid-column:1/-1;background:#174e3c;color:#fff}.account p{margin:5px 0;color:#dfede6}.balance{font-size:2rem;font-weight:bold;margin:10px 0!important}form{display:grid;gap:11px}label{display:grid;gap:6px;font-size:.9rem;font-weight:bold}input,select{font:inherit;padding:11px;border:1px solid #cedad4;border-radius:8px}button{border:0;border-radius:8px;background:#176c4d;color:#fff;padding:12px;font-weight:bold;cursor:pointer}.notice{padding:13px 16px;border-radius:9px;background:#e8f7ef;color:#176c4d;margin:0 0 16px}.danger{background:#fff2df;color:#895314}.span{grid-column:1/-1}.actions{display:flex;justify-content:space-between;align-items:center;margin-top:18px}.actions form{display:block}.actions button{background:#edf2ef;color:#34564a}@media(max-width:650px){.grid{grid-template-columns:1fr}.account,.span{grid-column:auto}}
    </style>
</head>
<body><main class="wrap">
    <header class="top"><p class="eyebrow">Actividad 02 · Clases y métodos</p><h1>Operaciones de una cuenta</h1><p>Practica ingresos, retiros, pagos y transferencias con una cuenta guardada temporalmente en la sesión.</p></header>
    <?php if ($mensaje !== ''): ?><div class="notice"><?= h($mensaje) ?></div><?php endif; ?>
    <?php if (!$cuenta instanceof Cuenta): ?>
        <section class="card"><h2>Crear cuenta de práctica</h2><form method="post">
            <input type="hidden" name="accion" value="crear">
            <label>Número de cuenta<input name="numero" required maxlength="30"></label>
            <label>Nombre del titular<input name="titular" required maxlength="100"></label>
            <label>Saldo inicial (COP)<input type="number" name="saldo_inicial" min="0" step="1000" required></label>
            <label>Tipo de cuenta<select name="tipo"><option>Ahorros</option><option>Corriente</option></select></label>
            <button type="submit">Crear cuenta</button>
        </form></section>
    <?php else: ?>
        <section class="card account"><p>Cuenta <?= h($cuenta->getNumero()) ?> · <?= h($cuenta->getTipo()) ?></p><h2><?= h($cuenta->getTitular()) ?></h2><p class="balance"><?= pesos($cuenta->getSaldo()) ?></p><p>Saldo disponible</p></section>
        <div class="grid" style="margin-top:16px">
            <?php foreach (array('ingresar' => 'Ingresar dinero', 'retirar' => 'Retirar dinero', 'factura' => 'Pagar factura') as $accion => $titulo): ?>
                <section class="card"><h2><?= h($titulo) ?></h2><form method="post"><input type="hidden" name="accion" value="<?= h($accion) ?>"><label>Monto (COP)<input type="number" name="monto" min="1" step="1000" required></label><button type="submit">Confirmar</button></form></section>
            <?php endforeach; ?>
            <section class="card"><h2>Transferir a otro usuario</h2><form method="post"><input type="hidden" name="accion" value="transferir"><label>Número de cuenta destino<input name="numero_destino" maxlength="30" required></label><label>Nombre del destinatario<input name="nombre_destino" maxlength="100" required></label><label>Monto (COP)<input type="number" name="monto" min="1" step="1000" required></label><button type="submit">Transferir</button></form></section>
        </div>
        <?php if ($_SESSION['destinos']): ?><section class="card span" style="margin-top:16px"><h2>Destinos de esta práctica</h2><?php foreach ($_SESSION['destinos'] as $destino): ?><p><?= h($destino->getTitular()) ?> · cuenta <?= h($destino->getNumero()) ?> · <?= pesos($destino->getSaldo()) ?></p><?php endforeach; ?></section><?php endif; ?>
        <div class="actions"><span class="muted">Los datos duran mientras la sesión esté activa.</span><form method="post"><input type="hidden" name="accion" value="reiniciar"><button type="submit">Reiniciar práctica</button></form></div>
    <?php endif; ?>
</main></body>
</html>
