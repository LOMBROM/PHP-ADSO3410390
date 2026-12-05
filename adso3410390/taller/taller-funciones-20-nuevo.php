<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080608">
    <title>Taller PHP: 20 ejercicios</title>
    <style>
        :root {
            color-scheme: dark;
            --fondo: #090709;
            --panel: #171216;
            --borde: #3d2029;
            --rojo: #ff263e;
            --texto: #f2e9eb;
            --apagado: #b9a9ad;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 42px 20px 64px;
            background:
                radial-gradient(ellipse at 50% -15%, #52101b 0, transparent 42%),
                linear-gradient(180deg, #0a080a, #120b0f 58%, #080708);
            color: var(--texto);
            font: 16px/1.65 Georgia, "Times New Roman", serif;
        }
        body::before {
            content: "";
            position: fixed;
            z-index: 0;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 8% 10%, #ff10251c, transparent 24%),
                radial-gradient(ellipse at 92% 10%, #ff10251c, transparent 24%);
            animation: red-flicker 3.6s infinite;
        }
        main { position: relative; z-index: 1; width: min(1120px, 100%); margin: 0 auto; }
        .hero {
            position: relative;
            overflow: hidden;
            margin: 0 0 26px;
            padding: 30px 34px;
            border: 1px solid #712331;
            border-radius: 16px;
            background: linear-gradient(125deg, #211319, #100d11 68%);
            box-shadow: 0 0 28px #b5092933, inset 0 0 32px #e20b1710;
        }
        .hero::before, .hero::after {
            content: "";
            position: absolute;
            top: 17px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #ff263e;
            box-shadow: 0 0 8px 3px #ff263eaa, 0 0 24px 8px #ff102566;
            animation: bulb-flicker 2.8s infinite;
        }
        .hero::before { right: 22px; }
        .hero::after { right: 48px; animation-delay: .7s; }
        h1 { margin: 0; color: #fff0f1; font-size: clamp(1.8rem, 4vw, 2.7rem); letter-spacing: .04em; text-shadow: 0 0 13px #ff263e88; }
        .hero p { margin: 8px 0 0; color: #d2b8be; }
        .ejercicios { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 16px; }
        .exercise {
            min-width: 0;
            padding: 20px;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
            border: 1px solid var(--borde);
            border-radius: 13px;
            background: linear-gradient(145deg, #1b1519, #110e11);
            box-shadow: 0 8px 24px #0008, inset 0 0 20px #7d13200b;
            transition: border-color .25s ease, box-shadow .25s ease;
        }
        .exercise:hover { border-color: #9e2738; box-shadow: 0 0 18px #dd1b352b, 0 8px 24px #0008; }
        .exercise h3 { margin: 0 0 12px; color: #ff6676; font: 700 1.08rem/1.35 Georgia, serif; text-shadow: 0 0 8px #ff263e44; }
        .exercise pre { display: inline-block; max-width: 100%; padding: 10px 12px; border: 1px solid #38252c; border-radius: 8px; background: #0b090b; color: #eee1e4; font: 14px/1.5 Consolas, monospace; white-space: pre-wrap; overflow-wrap: anywhere; vertical-align: top; }
        @keyframes bulb-flicker {
            0%, 17%, 20%, 56%, 59%, 100% { opacity: 1; }
            18%, 57% { opacity: .25; }
            19%, 58% { opacity: .75; }
        }
        @keyframes red-flicker {
            0%, 19%, 22%, 58%, 61%, 100% { opacity: .72; }
            20%, 59% { opacity: .22; }
            21%, 60% { opacity: .55; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
        @media (max-width: 600px) {
            body { padding: 22px 14px 40px; }
            .hero { padding: 24px 22px; }
            .ejercicios { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main>
        <header class="hero">
            <h1>Taller de funciones PHP</h1>
            <p>Ejercicios 1 al 20 · Edición nocturna</p>
        </header>
        <div class="ejercicios">
    <?php
    // 1. Fecha y hora del sistema en diferentes formatos
    echo "<article class='exercise'><h3>1. Fecha y hora</h3>";
    echo date("d/m/Y") . "<br>";
    echo date("Y-m-d H:i:s") . "<br>";
    echo date("l d F Y") . "<br>";

    // 2. Tipos de datos con gettype()
    echo "<article class='exercise'><h3>2. Tipos de datos</h3>";
    $a = 5;
    $b = "Hola";
    $c = 5.7;
    $d = true;

    echo "a: " . gettype($a) . "<br>";
    echo "b: " . gettype($b) . "<br>";
    echo "c: " . gettype($c) . "<br>";
    echo "d: " . gettype($d) . "<br>";

    // 3. Resultado de isset($b)
    echo "<article class='exercise'><h3>3. isset(\$b)</h3>";
    var_dump(isset($b));
    echo "<br>";

    // 4. Aplicar unset($b) y mostrar isset($b)
    echo "<article class='exercise'><h3>4. unset(\$b) e isset(\$b)</h3>";
    unset($b);
    var_dump(isset($b));
    echo "<br>";

    // 5. Resultado de empty($c)
    echo "<article class='exercise'><h3>5. empty(\$c)</h3>";
    var_dump(empty($c));
    echo "<br>";

    // 6. Arreglo escalar, sort() y rsort()
    echo "<article class='exercise'><h3>6. Arreglo escalar</h3>";
    $nombres = array("Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro");

    echo "Original:<br>";
    print_r($nombres);
    echo "<br>";

    sort($nombres);
    echo "Ordenado con sort():<br>";
    print_r($nombres);
    echo "<br>";

    rsort($nombres);
    echo "Ordenado con rsort():<br>";
    print_r($nombres);
    echo "<br>";

    // 7. Arreglo asociativo, ksort() y krsort()
    echo "<article class='exercise'><h3>7. Arreglo asociativo</h3>";
    $ropa = array(
        "Camisa" => 48,
        "Pantalon" => 75,
        "Chaqueta" => 26,
        "Gorra" => 35,
        "Camiseta" => 45,
        "Medias" => 22,
        "Correa" => 17,
        "Zapatos" => 15
    );

    echo "Original:<br>";
    print_r($ropa);
    echo "<br>";

    ksort($ropa);
    echo "Ordenado con ksort():<br>";
    print_r($ropa);
    echo "<br>";

    krsort($ropa);
    echo "Ordenado con krsort():<br>";
    print_r($ropa);
    echo "<br>";

    // 8. Obtener subcadena
    echo "<article class='exercise'><h3>8. Subcadena</h3>";
    $cadena = "Devuelve una parte del string definida por los parametros start y length.";
    $buscarSubcadena = "definida por los parametros";
    $inicio = strpos($cadena, $buscarSubcadena);
    $subcadena = substr($cadena, $inicio, strlen($buscarSubcadena));
    echo $subcadena . "<br>";

    // 9. Cantidad de caracteres de la frase
    echo "<article class='exercise'><h3>9. Cantidad de caracteres</h3>";
    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
    echo strlen($frase) . "<br>";

    // 10. Convertir string en arreglo
    echo "<article class='exercise'><h3>10. String a arreglo</h3>";
    $texto = "Rosa*Juan*Pedro*Jose";
    $arreglo = explode("*", $texto);
    print_r($arreglo);
    echo "<br>";

    // 11. Reemplazar vocales minúsculas por mayúsculas
    echo "<article class='exercise'><h3>11. Vocales a mayúsculas</h3>";
    $frase2 = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
    $buscar = array("a", "e", "i", "o", "u");
    $reemplazar = array("A", "E", "I", "O", "U");
    echo str_replace($buscar, $reemplazar, $frase2) . "<br>";

    // Datos base para los ejercicios 12 al 20
    $nombre = "carlos perez";
    $email = "Carlos.Perez@correo.com";
    $peso = 64;
    $listaNombres = array("ana", "juan", "carlos perez", "maria");

    // 12. Nombre con mayúscula inicial
    echo "<article class='exercise'><h3>12. Mayúscula inicial</h3>";
    echo ucfirst($nombre) . "<br>";

    // 13. Email en minúscula
    echo "<article class='exercise'><h3>13. Email en minúscula</h3>";
    echo strtolower($email) . "<br>";

    // 14. Cuántas letras tiene el nombre
    echo "<article class='exercise'><h3>14. Cantidad de letras del nombre</h3>";
    echo strlen($nombre) . "<br>";

    // 15. Nombre del correo sin @ ni dominio (usando strstr)
    echo "<article class='exercise'><h3>15. Usuario del correo con strstr</h3>";
    $dominio = strstr($email, "@");
    $usuario = str_replace($dominio, "", $email);
    echo $usuario . "<br>";

    // 16. Reemplazar a -> @, e -> 3, i -> 1
    echo "<article class='exercise'><h3>16. Reemplazar letras</h3>";
    $cambio = str_replace(array("a", "e", "i"), array("@", "3", "1"), $nombre);
    echo $cambio . "<br>";

    // 17. Posición de @ en el email
    echo "<article class='exercise'><h3>17. Posición de @</h3>";
    echo strpos($email, "@") . "<br>";

    // 18. Raíz cuadrada del peso con sqrt
    echo "<article class='exercise'><h3>18. Raíz cuadrada del peso</h3>";
    echo sqrt($peso) . "<br>";

    // 19. Últimos 4 caracteres del nombre
    echo "<article class='exercise'><h3>19. Últimos 4 caracteres</h3>";
    echo substr($nombre, -4) . "<br>";

    // 20. Verificar si el nombre ya existe en un vector
    echo "<article class='exercise'><h3>20. Buscar nombre en vector</h3>";
    if (in_array($nombre, $listaNombres)) {
        echo "El nombre ya existe";
    } else {
        echo "El nombre no existe";
    }
    
    echo "</article>";
    ?>
        </div>
    </main>
</body>
</html>

