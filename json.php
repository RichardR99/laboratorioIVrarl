<?php
header('Content-Type: application/json');

$nombre = $_POST['nombre'];
$edad = intval($_POST['edad']);
$sueldo = floatval($_POST['sueldo']);

$sueldo_neto = $sueldo - ($sueldo * 0.10);

if($edad >= 18 && $sueldo_neto > 450){

    $respuesta = [
        "status" => true,
        "mensaje" => "Felicidades $nombre, su perfil es apto. Su sueldo neto será $" . number_format($sueldo_neto, 2)
    ];

}else{

    $respuesta = [
        "status" => false,
        "mensaje" => "Solicitud rechazada. El perfil no cumple con los criterios mínimos de edad o ingresos. Ingreso calculado: $" . number_format($sueldo_neto, 2)
    ];
}

echo json_encode($respuesta);
?>