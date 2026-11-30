<?php
// admin-post.php simulado: contexto do painel; o usuário é administrador só com o cookie teste_admin=1.
require dirname( __DIR__ ) . '/wp.php';
$GLOBALS['wp_contexto_admin'] = true;
msserver_teste_carregar_plugin();
do_action( 'admin_post_' . ( $_REQUEST['action'] ?? '' ) );
