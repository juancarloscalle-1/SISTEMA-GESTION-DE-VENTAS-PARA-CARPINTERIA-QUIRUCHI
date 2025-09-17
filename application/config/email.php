<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config = array(
    'protocol'  => 'smtp',
    'smtp_host' => 'ssl://smtp.gmail.com',
    'smtp_port' => 465,
    'smtp_user' => 'juancarloscalle744@gmail.com', // Reemplaza con tu correo de Gmail
    'smtp_pass' => 'xnemydnvhhuleizo',       // Reemplaza con tu contraseña de Gmail o clave generada por la app si tienes la verificación de dos pasos
    'mailtype'  => 'html',                // El tipo de correo puede ser 'text' o 'html'
    'charset'   => 'utf-8',
    'wordwrap'  => TRUE,
    'newline'   => "\r\n"                 // Imprescindible para que funcione en servidores como Gmail
);
