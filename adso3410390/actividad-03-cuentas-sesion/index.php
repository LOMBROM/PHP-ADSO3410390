<?php
session_start();
require_once __DIR__ . '/clases/Cuenta.class.php';

if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) $_SESSION['cuentas'] = array();
$mensaje = isset($_SESSION['mensaje']) ? $_SESSION['mensaje'] : '';
unset($_SESSION['mensaje']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = isset($_POST['accion']) ? $_POST['accion'] : '';
    if ($accion === 'borrar_todo') {
        $_SESSION['cuentas'] = array();
        $_SESSION['mensaje'] = 'Se borraron las cuentas guardadas en esta sesión.';
    } elseif ($accion === 'crear') {
        $numero = trim(isset($_POST['numero']) ? $_POST['numero'] : '');
        $titular = trim(isset($_POST['titular']) ? $_POST['titular'] : '');
        $saldo = isset($_POST['saldo_inicial']) ? $_POST['saldo_inicial'] : '';
        $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
        if ($numero === '' || $titular === '' || !is_numeric($saldo) || (float) $saldo < 0 || !in_array($tipo, array('Ahorros', 'Corriente'), true)) {
            $_SESSION['mensaje'] = 'Revisa los datos. El número y el titular son obligatorios y el saldo no puede ser negativo.';
        } elseif (isset($_SESSION['cuentas'][$numero])) {
            $_SESSION['mensaje'] = 'Ya existe una cuenta con ese número.';
        } else {
            $_SESSION['cuentas'][$numero] = new Cuenta($numero, $titular, $saldo, $tipo);
            $_SESSION['mensaje'] = 'Cuenta creada y guardada en la sesión.';
        }
    } else {
        $numeroOrigen = trim(isset($_POST['numero_origen']) ? $_POST['numero_origen'] : '');
        $numeroDestino = trim(isset($_POST['numero_destino']) ? $_POST['numero_destino'] : '');
        $monto = isset($_POST['monto']) ? $_POST['monto'] : '';
        if (!isset($_SESSION['cuentas'][$numeroOrigen])) {
            $_SESSION['mensaje'] = 'Selecciona una cuenta de origen válida.';
        } else {
            $origen = $_SESSION['cuentas'][$numeroOrigen];
            $ok = false;
            if ($accion === 'ingresar') $ok = $origen->ingresar($monto);
            if ($accion === 'retirar') $ok = $origen->retirar($monto);
            if ($accion === 'factura') $ok = $origen->pagarFactura($monto);
            if ($accion === 'transferir' && isset($_SESSION['cuentas'][$numeroDestino])) {
                $ok = $origen->transferir($_SESSION['cuentas'][$numeroDestino], $monto);
            }
            $_SESSION['mensaje'] = $ok ? 'Transacción realizada. Los saldos de la sesión se actualizaron.' : 'No se pudo realizar. Verifica el monto, el saldo y las cuentas seleccionadas.';
        }
    }
    header('Location: index.php');
    exit;
}

function h($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
function pesos($valor) { return '$' . number_format((float) $valor, 0, ',', '.'); }
$cuentas = $_SESSION['cuentas'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actividad 03 · Cuentas en sesión</title>
    <style>
        :root{font-family:Arial,sans-serif;color:#19352e;background:#f2f6f4}*{box-sizing:border-box}body{margin:0;padding:34px 16px}.wrap{max-width:1100px;margin:auto}.top{margin-bottom:22px}.eyebrow{color:#16815b;text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;font-weight:bold}.top h1{font-size:clamp(1.8rem,5vw,2.6rem);margin:7px 0}.top p,.muted{color:#60716b;line-height:1.5}.notice{padding:13px 16px;border-radius:9px;background:#e8f7ef;color:#176c4d;margin:0 0 16px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.card{background:#fff;border-radius:15px;padding:22px;box-shadow:0 10px 28px #15342a0c}.card h2{margin:0 0 15px;font-size:1.15rem}.accounts{grid-column:1/-1}.account{display:flex;justify-content:space-between;gap:15px;align-items:center;padding:12px 0;border-bottom:1px solid #e5eee9}.account:last-child{border-bottom:0}.account strong{display:block;margin-bottom:5px}.balance{font-size:1.1rem;font-weight:bold;color:#176c4d;white-space:nowrap}form{display:grid;gap:11px}label{display:grid;gap:6px;font-size:.9rem;font-weight:bold}input,select{font:inherit;padding:11px;border:1px solid #cedad4;border-radius:8px}button{border:0;border-radius:8px;background:#176c4d;color:#fff;padding:12px;font-weight:bold;cursor:pointer}.danger{background:#fff2df;color:#895314}.foot{display:flex;justify-content:space-between;align-items:center;margin-top:16px}.foot form{display:block}.foot button{background:#edf2ef;color:#34564a}.empty{padding:18px;background:#f7faf8;border-radius:9px;color:#60716b}@media(max-width:680px){.grid{grid-template-columns:1fr}.accounts{grid-column:auto}.foot,.account{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body><main class="wrap">
    <header class="top"><p class="eyebrow">Actividad 03 · Objetos y sesiones</p><h1>Varias cuentas bancarias</h1><p>Los objetos de tipo <code>Cuenta</code> quedan guardados en el vector <code>$_SESSION['cuentas']</code>, por eso sus saldos permanecen disponibles entre páginas mientras dure la sesión.</p></header>
    <?php if ($mensaje !== ''): ?><div class="notice"><?= h($mensaje) ?></div><?php endif; ?>
    <div class="grid">
        <section class="card"><h2>Crear una cuenta</h2><form method="post">
            <input type="hidden" name="accion" value="crear">
            <label>Número de cuenta<input name="numero" required maxlength="30"></label>
            <label>Nombre del titular<input name="titular" required maxlength="100"></label>
            <label>Saldo inicial (COP)<input type="number" name="saldo_inicial" min="0" step="1000" required></label>
            <label>Tipo de cuenta<select name="tipo"><option>Ahorros</option><option>Corriente</option></select></label>
            <button type="submit">Crear y guardar</button>
        </form></section>
        <section class="card"><h2>Realizar una transacción</h2>
            <?php if (!$cuentas): ?><p class="empty">Crea al menos una cuenta para habilitar las transacciones.</p><?php else: ?>
                <form method="post">
                    <label>Cuenta de origen<select name="numero_origen" required><?php foreach ($cuentas as $cuenta): ?><option value="<?= h($cuenta->getNumero()) ?>"><?= h($cuenta->getNumero() . ' · ' . $cuenta->getTitular()) ?></option><?php endforeach; ?></select></label>
                    <label>Acción<select name="accion"><option value="ingresar">Ingresar dinero</option><option value="retirar">Retirar dinero</option><option value="factura">Pagar factura</option><option value="transferir">Transferir a otra cuenta</option></select></label>
                    <label>Cuenta destino <span class="muted">(solo para transferir)</span><select name="numero_destino"><option value="">Selecciona una cuenta</option><?php foreach ($cuentas as $cuenta): ?><option value="<?= h($cuenta->getNumero()) ?>"><?= h($cuenta->getNumero() . ' · ' . $cuenta->getTitular()) ?></option><?php endforeach; ?></select></label>
                    <label>Monto (COP)<input type="number" name="monto" min="1" step="1000" required></label>
                    <button type="submit">Procesar transacción</button>
                </form>
            <?php endif; ?>
        </section>
        <section class="card accounts"><h2>Cuentas guardadas en esta sesión</h2>
            <?php if (!$cuentas): ?><p class="empty">Aún no hay cuentas registradas.</p><?php else: ?>
                <?php foreach ($cuentas as $cuenta): ?><div class="account"><div><strong><?= h($cuenta->getTitular()) ?> · <?= h($cuenta->getTipo()) ?></strong><span class="muted">Número <?= h($cuenta->getNumero()) ?></span></div><div class="balance"><?= pesos($cuenta->getSaldo()) ?></div></div><?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
    <div class="foot"><span class="muted">La sesión es temporal; los datos no se guardan en una base de datos.</span><form method="post" onsubmit="return confirm('¿Borrar todas las cuentas de esta sesión?')"><input type="hidden" name="accion" value="borrar_todo"><button type="submit">Borrar todas las cuentas</button></form></div>
</main></body>
</html>
