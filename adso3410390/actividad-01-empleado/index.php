<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actividad 01 · Empleado</title>
    <style>
        :root{font-family:Arial,sans-serif;color:#18332d;background:#f3f7f4}*{box-sizing:border-box}body{margin:0;padding:40px 18px}.panel{max-width:760px;margin:auto;background:white;padding:34px;border-radius:18px;box-shadow:0 14px 40px #16382a12}h1{margin:4px 0 10px;font-size:clamp(1.8rem,5vw,2.5rem)}p{line-height:1.55;color:#526760}.eyebrow{color:#16815b;text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;font-weight:bold}form{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:26px}label{display:grid;gap:7px;font-weight:600;font-size:.92rem}input{font:inherit;padding:12px;border:1px solid #cbd9d2;border-radius:9px}input:focus{outline:2px solid #42a981;border-color:transparent}.wide{grid-column:1/-1}button{border:0;border-radius:9px;background:#176c4d;color:white;padding:14px;font-size:1rem;font-weight:bold;cursor:pointer}.hint{font-size:.85rem}@media(max-width:560px){form{grid-template-columns:1fr}.wide{grid-column:auto}}
    </style>
</head>
<body>
<main class="panel">
    <p class="eyebrow">Taller de programación orientada a objetos</p>
    <h1>Registro de empleado</h1>
    <p>Completa los datos para calcular la edad, verificar el derecho al voto y revisar el criterio de impuestos del ejercicio.</p>
    <form action="procesardatos.php" method="post">
        <label>Nombre completo<input type="text" name="nombre" maxlength="100" required></label>
        <label>Sueldo mensual (COP)<input type="number" name="sueldo" min="0" step="1000" required></label>
        <label>Correo electrónico<input type="email" name="email" maxlength="150" required></label>
        <label>Fecha de nacimiento<input type="date" name="fecha_nacimiento" required></label>
        <label>Peso (kg)<input type="number" name="peso" min="1" max="500" step="0.1" required></label>
        <label>Altura (m)<input type="number" name="altura" min="0.3" max="2.8" step="0.01" required></label>
        <button class="wide" type="submit">Procesar empleado</button>
    </form>
    <p class="hint">Regla del taller: paga impuestos si su sueldo supera $2.000.000.</p>
</main>
</body>
</html>
