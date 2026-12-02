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

$sentSelect = "*";
$sentFrom = " personas";
$sentWhere = "";
$sentOrder = "nombre";

// Miro si hay filtrado
if (isset($_POST["f"])) {
    $nombre = mb_trim($_POST["nombre"]) ?? "";

    if ($nombre) {
        $nombre = mb_strtoupper($nombre);
        $sentWhere =  "upper(nombre) regexp '.*$nombre.*'";
    }
}

$sentencia = "SELECT $sentSelect " .
    " from $sentFrom ";
if ($sentWhere) {
    $sentencia .= " where $sentWhere ";
}

if ($sentOrder) {
    $sentencia .= " order by $sentOrder ";
}

$consulta = mysqli_query($bd, $sentencia);

$filas = [];

// Recoger consulta como array asociativo (el que le gusta a Vicente)
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\"pruebaBaseDatos_abrir.php?id={$fila["id_persona"]}\">" .
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">" .
        "</a> " .
        "<a href=\"pruebaBaseDatos_modificar.php?id={$fila["id_persona"]}\">" .
        "<img src=\"/imagenes/24x24/modificar.png\" alt=\"modificar\">" .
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
    Criterios de filtrado
    <form action="" method="POST">
        Nombre: <input type="text" name="nombre">
        <input type="submit" value="Filtrar" name="f">
    </form>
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
