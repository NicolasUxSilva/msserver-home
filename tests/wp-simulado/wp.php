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
	$GLOBALS['wp_acoes'][ $hook ] = ( $GLOBALS['wp_acoes'][ $hook ] ?? 0 ) + 1;
	if ( empty( $GLOBALS['wp_hooks'][ $hook ] ) ) return;
	ksort( $GLOBALS['wp_hooks'][ $hook ] );
	foreach ( $GLOBALS['wp_hooks'][ $hook ] as $cbs ) foreach ( $cbs as $cb ) call_user_func_array( $cb, $args );
}
function did_action( $hook ) { return $GLOBALS['wp_acoes'][ $hook ] ?? 0; }
function apply_filters( $hook, $valor, ...$args ) {
	if ( empty( $GLOBALS['wp_hooks'][ $hook ] ) ) return $valor;
	ksort( $GLOBALS['wp_hooks'][ $hook ] );
	foreach ( $GLOBALS['wp_hooks'][ $hook ] as $cbs ) foreach ( $cbs as $cb ) $valor = call_user_func_array( $cb, array_merge( array( $valor ), $args ) );
	return $valor;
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
	header( 'Content-Type: text/html; charset=UTF-8' );
	msserver_teste_consulta();
	do_action( 'wp_enqueue_scripts' );
	$tema     = __DIR__ . '/tema.php';
	$template = apply_filters( 'template_include', $tema );
	if ( $template === $tema ) {
		header( 'X-Teste-Origem: wordpress' );
	}
	include $template;
}

// ——— Páginas do suporte (Awesome Support) e o que o tema e os plugins enfileiram ———

class WP_Post {
	public $ID;
	public $post_name;
	public $post_title;
	public $post_content;
	public $post_type;
	public function __construct( array $d ) { foreach ( $d as $k => $v ) $this->$k = $v; }
}
class WP_Dependencies {
	public $queue = array();
	public $registered = array();
	public function enqueue( $handle, $src ) { $this->registered[ $handle ] = (object) array( 'src' => $src ); $this->queue[] = $handle; }
	public function dequeue( $handle ) { $this->queue = array_values( array_diff( $this->queue, array( $handle ) ) ); }
}
$GLOBALS['wp_estilos'] = new WP_Dependencies();
$GLOBALS['wp_scripts_fila'] = new WP_Dependencies();
function wp_styles() { return $GLOBALS['wp_estilos']; }
function wp_scripts() { return $GLOBALS['wp_scripts_fila']; }
function __( $texto, $dominio = 'default' ) { return apply_filters( "gettext_{$dominio}", $texto, $texto, $dominio ); }

/** Consulta da página: as três páginas do suporte, um chamado (/ticket/…/) ou outra página. */
function msserver_teste_consulta() {
	$caminho = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	$GLOBALS['wp_objeto'] = null;
	$GLOBALS['wp_tipo']   = '';
	$paginas = array( 'obter-suporte' => '[supportlogin]', 'enviar-chamado' => '[ticket-submit]', 'meus-chamados' => '<div class="elementor">[tickets]</div>' );
	if ( preg_match( '#^/([a-z-]+)/$#', $caminho, $m ) && isset( $paginas[ $m[1] ] ) ) {
		$GLOBALS['wp_tipo']   = 'page';
		$GLOBALS['wp_objeto'] = new WP_Post( array( 'ID' => 10, 'post_name' => $m[1], 'post_title' => ucfirst( str_replace( '-', ' ', $m[1] ) ), 'post_content' => $paginas[ $m[1] ], 'post_type' => 'page' ) );
	} elseif ( preg_match( '#^/ticket/([a-z0-9-]+)/$#', $caminho, $m ) ) {
		$GLOBALS['wp_tipo']   = 'ticket';
		$GLOBALS['wp_objeto'] = new WP_Post( array( 'ID' => 77, 'post_name' => $m[1], 'post_title' => 'Servidor não liga', 'post_content' => 'O servidor não liga desde ontem.', 'post_type' => 'ticket' ) );
	}
	$GLOBALS['wp_laco'] = $GLOBALS['wp_objeto'] ? 1 : 0;
	// Tema e plugins enfileiram os seus arquivos; o Awesome Support, os dele.
	wp_styles()->enqueue( 'hello-elementor', '/wp-content/themes/hello-elementor/style.css' );
	wp_styles()->enqueue( 'elementor-frontend', '/wp-content/plugins/elementor/assets/css/frontend.min.css' );
	wp_styles()->enqueue( 'global-styles', '' );
	wp_styles()->enqueue( 'wpas-plugin-styles', '/wp-content/plugins/awesome-support/assets/public/css/public.css' );
	wp_scripts()->enqueue( 'ht_ctc_app_js', '/wp-content/plugins/click-to-chat-for-whatsapp/new/inc/assets/js/app.js' );
	wp_scripts()->enqueue( 'wpas-plugin-script', '/wp-content/plugins/awesome-support/assets/public/js/public-dist.js' );
	wp_scripts()->enqueue( 'jquery-core', '/wp-includes/js/jquery/jquery.min.js' );
}
function get_queried_object() { return $GLOBALS['wp_objeto']; }
function is_page() { return 'page' === $GLOBALS['wp_tipo']; }
function is_singular( $tipo = '' ) { return '' !== $GLOBALS['wp_tipo'] && ( '' === $tipo || $tipo === $GLOBALS['wp_tipo'] ); }
function single_post_title( $prefixo = '', $exibir = true ) { return $GLOBALS['wp_objeto'] ? $GLOBALS['wp_objeto']->post_title : ''; }
function have_posts() { return $GLOBALS['wp_laco'] > 0; }
function the_post() { $GLOBALS['wp_laco']--; }
function the_content() { echo '<div class="wpas-ticket-content"><p>' . esc_html( $GLOBALS['wp_objeto']->post_content ) . '</p><h3>' . esc_html( __( 'Write a reply', 'awesome-support' ) ) . '</h3><input type="hidden" name="client_reply" value="nonce-resposta"></div>'; }
function get_post_meta( $id, $chave, $um = false ) { return ''; }
function setup_postdata( $p ) { return true; }
function wp_reset_postdata() {}
function do_shortcode( $s ) {
	return preg_replace_callback(
		'/\[(ticket-submit|tickets|supportlogin)\]/',
		function ( $m ) {
			if ( 'ticket-submit' === $m[1] ) {
				return '<form class="wpas-form" id="wpas-new-ticket" method="post"><label for="wpas_title">' . esc_html( __( 'Subject', 'awesome-support' ) ) . '</label><input id="wpas_title" name="wpas_title"><input type="hidden" name="wpas_nonce" value="nonce-chamado"><button type="submit">' . esc_html( __( 'Submit', 'awesome-support' ) ) . '</button></form>';
			}
			if ( 'tickets' === $m[1] ) {
				return '<table class="wpas-table" id="wpas_ticketlist"><tr><td>' . esc_html( __( 'Status', 'awesome-support' ) ) . '</td></tr></table>';
			}
			return '<form class="wpas-form" id="wpas_form_login" method="post"><input type="hidden" name="_wpnonce" value="nonce-login"><button type="submit">' . esc_html( __( 'Log in', 'awesome-support' ) ) . '</button> <a href="#cadastro">' . esc_html( __( 'Register', 'awesome-support' ) ) . '</a></form>';
		},
		(string) $s
	);
}
add_filter( 'the_content', 'do_shortcode', 11 );
function wp_head() {
	foreach ( wp_styles()->queue as $h ) echo "<link rel='stylesheet' id='" . esc_attr( $h ) . "-css' href='" . esc_url( wp_styles()->registered[ $h ]->src ) . "'>\n";
	// Medição impressa direto pelo WordPress (como no site atual), fora da fila de arquivos.
	echo "<!-- Google Tag Manager --><script>window.__medicaoWordPress=(window.__medicaoWordPress||0)+1;</script><!-- End Google Tag Manager -->\n";
}
function wp_footer() {
	foreach ( wp_scripts()->queue as $h ) echo "<script id='" . esc_attr( $h ) . "-js' src='" . esc_url( wp_scripts()->registered[ $h ]->src ) . "'></script>\n";
	echo '<!--BEGIN LEADSTER SCRIPT--><script type="text/javascript">(function (n,r,l,d) {try {var h=r.head||r.getElementsByTagName("head")[0],s=r.createElement("script");s.defer=true;s.setAttribute("type","text/javascript");s.setAttribute("src",l);n.neuroleadId=d;h.appendChild(s);} catch (e) {}})(window,document,"https://cdn.leadster.com.br/neurolead/neurolead.min.js", "I3pl9UvfHdBTdQx6dyiMZXYlX");</script><!--END LEADSTER SCRIPT-->' . "\n";
	echo '<div class="ht-ctc ht-ctc-chat" id="ht-ctc-chat" style="display: none;  position: fixed; top: 350px; right: 15px;">WhatsApp</div>' . "\n";
}

function msserver_teste_carregar_plugin() {
	require __DIR__ . '/wp-content/plugins/msserver-site-novo/msserver-site-novo.php';
	// Plugin separado do suporte ativo (carrega depois deste, em ordem alfabética).
	if ( is_file( __DIR__ . '/suporte-separado.flag' ) ) {
		function msserver_suporte_paginas() { return array(); }
	}
}
