<?php
// Roteador do servidor embutido do PHP: arquivos que existem saem direto (como no nginx/Apache);
// /wp-admin/*.php roda o arquivo; o resto vai para o index.php (WordPress).
$caminho = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$arquivo = __DIR__ . $caminho;
if ( '/' !== $caminho && is_file( $arquivo ) && ! str_ends_with( $arquivo, '.php' ) ) {
	return false;
}
if ( preg_match( '#^/wp-admin/[a-z-]+\.php$#', $caminho ) && is_file( $arquivo ) ) {
	require $arquivo;
	return true;
}
require __DIR__ . '/index.php';
