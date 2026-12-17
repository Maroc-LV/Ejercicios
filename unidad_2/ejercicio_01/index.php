<?php

$registros = [
    ['jugador' => 'pixel_hero96', 'puntuacion' => 1200, 'fecha' => '2024-06-15'],
    ['jugador' => 'cyber_ninja22', 'puntuacion' => 1500, 'fecha' => '2024-07-02'],
    ['jugador' => 'storm_wolf', 'puntuacion' => 1800, 'fecha' => '2024-07-10'],
    ['jugador' => 'galactic_gamer', 'puntuacion' => 1100, 'fecha' => '2024-06-30'],
    ['jugador' => 'arcade_master', 'puntuacion' => 1600, 'fecha' => '2024-07-15'],
    ['jugador' => 'star_chaser91', 'puntuacion' => 1400, 'fecha' => '2024-05-25'],
    ['jugador' => 'vortex_warrior', 'puntuacion' => 1700, 'fecha' => '2024-07-20'],
    ['jugador' => 'lone_wolf47', 'puntuacion' => 1300, 'fecha' => '2024-06-05'],
    ['jugador' => 'game_wizard99', 'puntuacion' => 1450, 'fecha' => '2024-07-28'],
    ['jugador' => 'cosmic_rider22', 'puntuacion' => 1550, 'fecha' => '2024-04-10'],
];

$sumaPuntuaciones = 0;
foreach ($registros as $registro) {
    $sumaPuntuaciones += $registro['puntuacion'];
}

$cantidadRegistros = count($registros);
$promedio = $cantidadRegistros > 0 ? $sumaPuntuaciones / $cantidadRegistros : 0;

// El formato YYYY-MM-DD permite comparar las fechas en orden cronológico.
$registrosDeJulio = array_filter($registros, function (array $registro): bool {
    return $registro['fecha'] >= '2024-07-01' && $registro['fecha'] <= '2024-07-31';
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Puntuaciones de jugadores</title>
</head>
<body>
    <main>
        <h1>Puntuaciones de jugadores</h1>
        <p>Promedio de puntuaciones: <?= $promedio ?></p>
        <section>
            <h2>Resultado del filtro: julio de 2024</h2>
            <ul>
                <?php foreach ($registrosDeJulio as $registro): ?>
                    <li><?= htmlspecialchars($registro['jugador'], ENT_QUOTES, 'UTF-8') ?>: <?= $registro['puntuacion'] ?>, fecha: <?= htmlspecialchars($registro['fecha'], ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
</body>
</html>
