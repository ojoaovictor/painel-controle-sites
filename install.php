<?php

mkdir("api");
mkdir("assets");
mkdir("templates");

file_put_contents("config.php",'<?php
$host="localhost";
$user="SEU_DB_USER";
$pass="SUA_SENHA_DB";
$db="painel_sites";
$conn=new mysqli($host,$user,$pass,$db);
session_start();
?>');

file_put_contents("index.php","Painel instalado");

echo "Painel criado";