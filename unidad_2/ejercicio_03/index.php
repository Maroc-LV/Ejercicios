<?php

$zonas = [
    'A' => ['precioBoleto' => 500, 'totalEspacios' => 200, 'espaciosVendidos' => 150],
    'B' => ['precioBoleto' => 300, 'totalEspacios' => 300, 'espaciosVendidos' => 200],
    'C' => ['precioBoleto' => 200, 'totalEspacios' => 500, 'espaciosVendidos' => 300],
];

$resultadosPorZona = [];
foreach ($zonas as $zona => $datos) {
    $espaciosVendidos = $datos['espaciosVendidos'];
    $boletosDisponibles = $datos['totalEspacios'] - $espaciosVendidos;

    if ($espaciosVendidos > 0) {
        $totalRecaudado = $datos['precioBoleto'] * $espaciosVendidos;
    } else {
        $totalRecaudado = 0;
    }

    $resultadosPorZona[$zona] = [
        'espaciosVendidos' => $espaciosVendidos,
        'boletosDisponibles' => $boletosDisponibles,
        'totalRecaudado' => $totalRecaudado,
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta de boletos del concierto</title>
</head>
<body>
    <main>
        <h1>Venta de boletos del concierto</h1>
        <table>
            <caption>Boletos disponibles por zona</caption>
            <thead>
                <tr>
                    <th scope="col">Zona</th>
                    <th scope="col">Espacios vendidos</th>
                    <th scope="col">Boletos disponibles</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultadosPorZona as $zona => $resultado): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($zona, ENT_QUOTES, 'UTF-8') ?></th>
                        <td><?= $resultado['espaciosVendidos'] ?></td>
                        <td><?= $resultado['boletosDisponibles'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <table>
            <caption>Total de dinero recaudado por zona</caption>
            <thead>
                <tr>
                    <th scope="col">Zona</th>
                    <th scope="col">Total recaudado (MXN)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultadosPorZona as $zona => $resultado): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($zona, ENT_QUOTES, 'UTF-8') ?></th>
                        <td><?= number_format($resultado['totalRecaudado'], 2, '.', ',') ?> MXN</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
