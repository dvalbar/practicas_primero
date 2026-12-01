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
$consulta = mysqli_query($bd, "SELECT * from personas");

$filas = [];

// Recoger consulta como array asociativo (el que le gusta a Vicente)
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\abrir.php?id={$fila["id_persona"]}>" .
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">" .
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
    <h3>Prueba Base de Datos.</h3>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($filas as $value) {
                echo "<tr>";
                echo "<td>{$value["nombre"]}</td>";
                echo "<td>{$value["enlace"]}</td>";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>
<?php

}
