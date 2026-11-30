<?php
// Front controller do WordPress simulado: carrega o plugin, roda plugins_loaded e, se o plugin não
// atender a requisição, responde como o WordPress original.
require __DIR__ . '/wp.php';
msserver_teste_carregar_plugin();
if ( '/__ativar' === $_SERVER['REQUEST_URI'] ) {
	foreach ( $GLOBALS['wp_ativar'] as $cb ) {
		$cb();
	}
	exit( 'ativado' );
}
do_action( 'plugins_loaded' );
msserver_teste_wordpress();
