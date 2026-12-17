<?php

$mascotas = [
    ['nombre' => 'Bombón', 'especie' => 'Perro', 'edad' => 4],
    ['nombre' => 'Nina', 'especie' => 'Gato', 'edad' => 2],
    ['nombre' => 'Iris', 'especie' => 'Ave', 'edad' => 1],
    ['nombre' => 'Nemo', 'especie' => 'Pez', 'edad' => 3],
    ['nombre' => 'Zeus', 'especie' => 'Perro', 'edad' => 5],
    ['nombre' => 'Phoebe', 'especie' => 'Gato', 'edad' => 6],
    ['nombre' => 'Oscar', 'especie' => 'Lagarto', 'edad' => 2],
    ['nombre' => 'Luis', 'especie' => 'Perro', 'edad' => 3],
    ['nombre' => 'Ramón', 'especie' => 'Gato', 'edad' => 4],
    ['nombre' => 'Rogelio', 'especie' => 'Pez', 'edad' => 1],
];

$totalesPorEspecie = [];
$menoresDeDos = 0;
$entreDosYCuatro = 0;
$mayoresDeCuatro = 0;

foreach ($mascotas as $mascota) {
    $especie = $mascota['especie'];
    $edad = $mascota['edad'];

    // Al registrar cada especie por primera vez, se conserva el orden de aparición.
    if (!isset($totalesPorEspecie[$especie])) {
        $totalesPorEspecie[$especie] = ['sumaEdades' => 0, 'cantidad' => 0];
    }
    $totalesPorEspecie[$especie]['sumaEdades'] += $edad;
    $totalesPorEspecie[$especie]['cantidad']++;

    if ($edad < 2) {
        $menoresDeDos++;
    } elseif ($edad <= 4) {
        $entreDosYCuatro++;
    } else {
        $mayoresDeCuatro++;
    }
}

$promediosPorEspecie = [];
foreach ($totalesPorEspecie as $especie => $totales) {
    // Cada especie acumulada tiene al menos una mascota.
    $promediosPorEspecie[$especie] = $totales['sumaEdades'] / $totales['cantidad'];
}

$mascotasPorRango = [
    'Menos de 2 años' => $menoresDeDos,
    '2 a 4 años' => $entreDosYCuatro,
    'Más de 4 años' => $mayoresDeCuatro,
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mascotas de la veterinaria</title>
</head>
<body>
    <main>
        <h1>Mascotas de la veterinaria</h1>
        <section>
            <h2>Promedio de edad por especie</h2>
            <ul>
                <?php foreach ($promediosPorEspecie as $especie => $promedio): ?>
                    <li><?= htmlspecialchars($especie, ENT_QUOTES, 'UTF-8') ?>: <?= round($promedio, 2) ?> <?= $promedio == 1 ? 'año' : 'años' ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section>
            <h2>Número de mascotas por rango de edad</h2>
            <ul>
                <?php foreach ($mascotasPorRango as $rango => $cantidad): ?>
                    <li><?= htmlspecialchars($rango, ENT_QUOTES, 'UTF-8') ?>: <?= $cantidad ?> <?= $cantidad === 1 ? 'mascota' : 'mascotas' ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
</body>
</html>
