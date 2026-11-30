<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

mysqli_report(MYSQLI_REPORT_OFF); // Definimos que se muestren los Warnings !!!

$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");
$server = "localhost:3307"; // Se ve en el docker-compose-bd.yml (puerto de la imagen mysql: 3307:3306)
$baseDatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($server, $user, $password, $baseDatos); // Conectar

if (!$bd->connect_errno) {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

$bd->set_charset("utf8"); // Poner UTF-8

$consulta = mysqli_query($bd, "SELECT * from personas");

$fila = mysqli_fetch_assoc($consulta);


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
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo()
{

?>
    <br>
    <h3>Prueba Base de Datos.</h3>

<?php

}
