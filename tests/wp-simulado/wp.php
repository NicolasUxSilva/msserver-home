<?php
/**
 * WordPress simulado para testar o plugin msserver-site-novo sem instalar o WordPress
 * (scripts/testar-plugin-site-novo.mjs). Implementa só as funções que o plugin usa, com o mesmo
 * comportamento das originais nesses casos. Opções gravadas em JSON (MSSERVER_TESTE_OPCOES).
 * Não é usado em produção.
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'DAY_IN_SECONDS', 86400 );
if ( getenv( 'MSSERVER_TESTE_DESLIGADO' ) || is_file( __DIR__ . '/desligado.flag' ) ) {
	define( 'MSSERVER_SITE_NOVO_DESLIGADO', true );
}

$GLOBALS['wp_hooks']  = array();
$GLOBALS['wp_contexto_admin'] = false; // is_admin(): requisição do painel (/wp-admin/)
$GLOBALS['wp_usuario_admin']  = ( $_COOKIE['teste_admin'] ?? '' ) === '1'; // usuário administrador conectado
$GLOBALS['wp_ativar'] = array();

function add_action( $hook, $cb, $prio = 10 ) { $GLOBALS['wp_hooks'][ $hook ][ $prio ][] = $cb; return true; }
function add_filter( $hook, $cb, $prio = 10 ) { return add_action( $hook, $cb, $prio ); }
function do_action( $hook, ...$args ) {
	if ( empty( $GLOBALS['wp_hooks'][ $hook ] ) ) return;
	ksort( $GLOBALS['wp_hooks'][ $hook ] );
	foreach ( $GLOBALS['wp_hooks'][ $hook ] as $cbs ) foreach ( $cbs as $cb ) call_user_func_array( $cb, $args );
}
function register_activation_hook( $file, $cb ) { $GLOBALS['wp_ativar'][] = $cb; }
function plugin_basename( $file ) { return 'msserver-site-novo/msserver-site-novo.php'; }

function msserver_teste_opcoes_arquivo() { return getenv( 'MSSERVER_TESTE_OPCOES' ) ?: __DIR__ . '/opcoes.json'; }
function msserver_teste_opcoes() { $f = msserver_teste_opcoes_arquivo(); return is_file( $f ) ? (array) json_decode( file_get_contents( $f ), true ) : array(); }
function get_option( $nome, $padrao = false ) { $o = msserver_teste_opcoes(); return array_key_exists( $nome, $o ) ? $o[ $nome ] : ( 'permalink_structure' === $nome ? '/%postname%/' : $padrao ); }
function update_option( $nome, $valor, $autoload = null ) { $o = msserver_teste_opcoes(); $o[ $nome ] = $valor; file_put_contents( msserver_teste_opcoes_arquivo(), json_encode( $o ) ); return true; }
function delete_option( $nome ) { $o = msserver_teste_opcoes(); unset( $o[ $nome ] ); file_put_contents( msserver_teste_opcoes_arquivo(), json_encode( $o ) ); return true; }

function is_admin() { return $GLOBALS['wp_contexto_admin']; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function is_ssl() { return false; }
function wp_unslash( $v ) { return $v; }
function wp_parse_url( $url, $comp = -1 ) { return parse_url( $url, $comp ); }
function home_url( $p = '' ) { return 'http://' . $_SERVER['HTTP_HOST'] . $p; }
function admin_url( $p = '' ) { return home_url( '/wp-admin/' . $p ); }
function plugins_url( $p, $file ) { return home_url( '/wp-content/plugins/msserver-site-novo/' . $p ); }
function untrailingslashit( $s ) { return rtrim( $s, '/\\' ); }
function add_query_arg( $chave, $valor, $url ) {
	$partes = parse_url( $url );
	parse_str( $partes['query'] ?? '', $q );
	$q[ $chave ] = $valor;
	return ( isset( $partes['scheme'] ) ? $partes['scheme'] . '://' . $partes['host'] . ( isset( $partes['port'] ) ? ':' . $partes['port'] : '' ) : '' ) . ( $partes['path'] ?? '/' ) . '?' . http_build_query( $q );
}
function remove_query_arg( $chave, $url ) {
	$partes = parse_url( $url );
	parse_str( $partes['query'] ?? '', $q );
	unset( $q[ $chave ] );
	return ( $partes['path'] ?? '/' ) . ( $q ? '?' . http_build_query( $q ) : '' );
}
function wp_safe_redirect( $url, $status = 302 ) { header( 'Location: ' . $url, true, $status ); return true; }
function nocache_headers() { header( 'Cache-Control: no-cache, must-revalidate, max-age=0, no-store, private' ); header( 'Expires: Wed, 11 Jan 1984 05:00:00 GMT' ); }
function status_header( $c ) { http_response_code( $c ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function esc_html__( $s ) { return esc_html( $s ); }
function wp_json_encode( $v ) { return json_encode( $v ); }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $s ) ); }
function wp_nonce_field( $acao ) { echo '<input type="hidden" name="_wpnonce" value="' . esc_attr( 'nonce-' . $acao ) . '">'; }
function check_admin_referer( $acao ) { if ( ( $_REQUEST['_wpnonce'] ?? '' ) !== 'nonce-' . $acao ) { http_response_code( 403 ); exit( 'nonce inválido' ); } return 1; }
function current_user_can( $cap ) { return $GLOBALS['wp_usuario_admin']; }
function wp_get_current_user() { return (object) array( 'user_login' => $GLOBALS['wp_usuario_admin'] ? 'admin-teste' : '' ); }
function wp_die( $m, $c = 500 ) { http_response_code( is_int( $c ) ? $c : 500 ); exit( $m ); }
function wp_date( $f, $t = null ) { return date( $f, $t ?? time() ); }
function add_menu_page() { return 'msserver-site-novo'; }

/** WordPress "original": qualquer página que o plugin não atender. */
function msserver_teste_wordpress() {
	header( 'X-Teste-Origem: wordpress' );
	header( 'Content-Type: text/html; charset=UTF-8' );
	echo '<!doctype html><html lang="pt-BR"><head><title>WordPress original</title></head><body><h1>WordPress original</h1><p>' . esc_html( $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI'] ) . '</p></body></html>';
}

function msserver_teste_carregar_plugin() {
	require __DIR__ . '/wp-content/plugins/msserver-site-novo/msserver-site-novo.php';
}
