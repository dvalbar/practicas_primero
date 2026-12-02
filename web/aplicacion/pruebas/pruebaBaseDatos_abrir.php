<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

// =======================================================================================
// === BASE DE DATOS ===
mysqli_report(MYSQLI_REPORT_OFF); // Desactiva los informes automáticos de errores y warnings de mysqli

$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");
$server = getenv("MYSQL_SERVIDOR");
$baseDatos = getenv("MYSQL_DATABASE");

$bd = @mysqli_connect($server, $user, $password, $baseDatos); // Conectar (@ para los warnings)

if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

$bd->set_charset("utf8"); // Poner UTF-8

// mysqli_query es para ejecutar las consultas

// Generar la consulta para una tabla

$id = intval($_GET["id"]) ?? -1;

if ($id === -1) {
    paginaError("No se ha indicado la persona");
    exit;
}

// Verificar que existe la persona
$sentencia = "SELECT * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);

if (!$consulta) {
    paginaError("Se ha producido un error en base de datos");
    exit;
}

// Obtener la fila
$filas = $consulta->fetch_assoc();

// Recoger consulta como array asociativo (el que le gusta a Vicente)
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\abrir.php?id={$fila["id_persona"]}>" .
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">" .
        "</a>" .
        "<a href=\abrir.php?id={$fila["id_persona"]}>" .
        "<img src=\"/imagenes/24x24/modificar.png\" alt=\"ver\">" .
        "</a>";

    $filas[] = $fila;
}

// =======================================================================================

$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Pruebas",
            "enlace" => "/aplicacion/pruebas/index.php"
        ],
        [
            "nombre" => "Base de Datos"
        ]
    ];

//dibuja la plantilla de la vista
inicioCabecera("PRUEBA BASE DE DATOS");
cabecera();
finCabecera();
inicioCuerpo("Prueba Base de Datos", $barraUbi);
cuerpo($filas); //llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo(array $filas)
{

?>
    <br>
    <h3>Abrir.</h3>
    <br>
    PERSONA<br>
    NOMBRE: <?= htmlspecialchars($filas["nombre"]) ?>
<?php

}
