<?php
// Página do plugin no painel simulado (administrador conectado).
require dirname( __DIR__ ) . '/wp.php';
$GLOBALS['wp_contexto_admin'] = true;
$GLOBALS['wp_usuario_admin']  = true;
msserver_teste_carregar_plugin();
msserver_sn_admin_pagina();
