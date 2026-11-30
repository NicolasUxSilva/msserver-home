<?php
/**
 * Roteador: decide, a cada requisição, se ela é atendida pelo site novo ou segue para o WordPress.
 * Mesmas regras do roteamento por nginx (docs/ROTEAMENTO.md):
 *  1. só GET ou HEAD (formulários, AJAX e a Store API seguem no WordPress);
 *  2. só endereços da lista do build (rotas.php), exatamente;
 *  3. sem parâmetros que só o WordPress entende (?s=, ?p=, ?page_id=, ?wc-ajax=, ?preview= …);
 *     parâmetros de campanha (utm_*, gclid) não contam;
 *  4. ?add-to-cart= só no /carrinho/ (o carrinho novo adiciona pela Store API).
 * E, além disso, o site precisa estar publicado — ou a prévia ativa neste navegador.
 */

defined( 'ABSPATH' ) || exit;

/** Parâmetros de URL que pertencem ao WordPress e ao WooCommerce. */
const MSSERVER_SN_PARAMETROS_WP = array( 's', 'p', 'page_id', 'preview', 'preview_id', 'preview_nonce', 'rest_route', 'wc-ajax', 'post_type', 'attachment_id', 'feed', 'cat', 'tag', 'author', 'm', 'year', 'monthnum', 'day', 'replytocom', 'wc-api', 'order', 'key', 'pay_for_order' );

/** Tipos dos arquivos servidos pelo plugin (páginas e arquivos da raiz do site novo). */
const MSSERVER_SN_TIPOS = array(
	'html' => 'text/html; charset=UTF-8',
	'json' => 'application/json; charset=UTF-8',
	'xml'  => 'application/xml; charset=UTF-8',
	'txt'  => 'text/plain; charset=UTF-8',
	'png'  => 'image/png',
	'jpg'  => 'image/jpeg',
	'webp' => 'image/webp',
	'svg'  => 'image/svg+xml',
	'ico'  => 'image/x-icon',
);

/** Ponto de entrada (plugins_loaded, prioridade 0). */
function msserver_sn_rotear() {
	if ( msserver_sn_desligado_por_config() || ( defined( 'WP_CLI' ) && WP_CLI ) || is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	$metodo = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( 'GET' !== $metodo && 'HEAD' !== $metodo ) {
		return;
	}
	$uri      = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$caminho  = rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) );
	$consulta = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	$estado   = msserver_sn_estado();

	// Link de prévia (?msserver-previa=TOKEN) e saída da prévia (?msserver-previa=sair).
	if ( isset( $_GET['msserver-previa'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- link de prévia, validado pelo token.
		$valor = (string) wp_unslash( $_GET['msserver-previa'] ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'sair' === $valor ) {
			msserver_sn_cookie_previa( '' );
		} elseif ( '' !== $estado['token'] && hash_equals( $estado['token'], $valor ) ) {
			msserver_sn_cookie_previa( $estado['token'] );
		}
		nocache_headers();
		wp_safe_redirect( remove_query_arg( 'msserver-previa', $uri ) );
		exit;
	}

	$publicado = 'publicado' === $estado['modo'];
	$previa    = ! $publicado && msserver_sn_previa_ativa( $estado );
	if ( ! $publicado && ! $previa ) {
		return;
	}
	$arquivo = msserver_sn_arquivo_da_rota( $caminho, $consulta );
	if ( null === $arquivo ) {
		return;
	}
	msserver_sn_servir( $arquivo, $previa, 'HEAD' === $metodo );
}

/**
 * Arquivo do build para o endereço, ou null quando o endereço segue no WordPress.
 */
function msserver_sn_arquivo_da_rota( string $caminho, string $consulta ): ?string {
	$rotas = msserver_sn_rotas();
	if ( ! isset( $rotas[ $caminho ] ) ) {
		return null;
	}
	if ( '' !== $consulta ) {
		$nomes = implode( '|', array_map( 'preg_quote', MSSERVER_SN_PARAMETROS_WP ) );
		if ( preg_match( '/(^|&)(' . $nomes . ')(=|&|$)/', $consulta ) ) {
			return null;
		}
		if ( '/carrinho/' !== $caminho && preg_match( '/(^|&)add-to-cart(=|&|$)/', $consulta ) ) {
			return null;
		}
	}
	return $rotas[ $caminho ];
}

/** A prévia está ativa neste navegador? (cookie com o token atual) */
function msserver_sn_previa_ativa( array $estado ): bool {
	$cookie = isset( $_COOKIE[ MSSERVER_SN_COOKIE ] ) ? (string) $_COOKIE[ MSSERVER_SN_COOKIE ] : '';
	return '' !== $estado['token'] && '' !== $cookie && hash_equals( $estado['token'], $cookie );
}

/** Liga (token) ou desliga ('') a prévia neste navegador. Vale por 7 dias. */
function msserver_sn_cookie_previa( string $token ) {
	$opcoes = array(
		'expires'  => '' === $token ? time() - DAY_IN_SECONDS : time() + 7 * DAY_IN_SECONDS,
		'path'     => '/',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	);
	setcookie( MSSERVER_SN_COOKIE, $token, $opcoes );
	if ( '' === $token ) {
		unset( $_COOKIE[ MSSERVER_SN_COOKIE ] );
	} else {
		$_COOKIE[ MSSERVER_SN_COOKIE ] = $token;
	}
}

/** Envia o arquivo do build e encerra a requisição. */
function msserver_sn_servir( string $arquivo, bool $previa, bool $so_cabecalho ) {
	$caminho = MSSERVER_SN_SITE . '/' . $arquivo;
	if ( ! is_file( $caminho ) ) {
		return; // Pacote incompleto: o WordPress responde.
	}
	$extensao = strtolower( pathinfo( $caminho, PATHINFO_EXTENSION ) );
	$tipo     = MSSERVER_SN_TIPOS[ $extensao ] ?? 'application/octet-stream';

	// O arquivo sai como está no build, sem passar por buffers de outros plugins.
	while ( ob_get_level() > 0 ) {
		ob_end_clean();
	}
	if ( function_exists( 'header_remove' ) ) {
		header_remove( 'Set-Cookie' );
		header_remove( 'Cache-Control' );
		header_remove( 'Pragma' );
		header_remove( 'Expires' );
	}
	status_header( 200 );
	header( 'Content-Type: ' . $tipo );
	header( 'X-Msserver-Origem: site-novo' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s', (int) filemtime( $caminho ) ) . ' GMT' );

	$conteudo = null;
	if ( $previa ) {
		// A prévia nunca fica em cache (nem do navegador nem de proxies) e não é indexada.
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		if ( 'html' === $extensao ) {
			$conteudo = msserver_sn_com_barra_previa( (string) file_get_contents( $caminho ) );
		}
	} else {
		header( 'Cache-Control: public, max-age=300' );
	}

	header( 'Content-Length: ' . ( null === $conteudo ? (string) filesize( $caminho ) : (string) strlen( $conteudo ) ) );
	if ( ! $so_cabecalho ) {
		if ( null === $conteudo ) {
			readfile( $caminho );
		} else {
			echo $conteudo; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML do build do site.
		}
	}
	exit;
}

/** Acrescenta, antes do </body>, a faixa que identifica a prévia. */
function msserver_sn_com_barra_previa( string $html ): string {
	$painel = esc_url( admin_url( 'admin.php?page=msserver-site-novo' ) );
	$sair   = esc_url( add_query_arg( 'msserver-previa', 'sair', home_url( '/' ) ) );
	$barra  = '<div id="msserver-previa" data-barra-inferior role="region" aria-label="Prévia do site novo" style="position:fixed;left:16px;bottom:16px;z-index:2147483000;max-width:calc(100% - 110px);display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;padding:10px 14px;border-radius:12px;background:#14122b;color:#fff;font:600 13px/1.35 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;box-shadow:0 12px 30px -10px rgba(0,0,0,.55)">'
		. '<span style="display:inline-flex;align-items:center;gap:8px" title="Só quem ativou a prévia vê esta versão; o público continua vendo o site original."><span aria-hidden="true" style="width:9px;height:9px;border-radius:50%;background:#f98305"></span>Prévia do site novo</span>'
		. '<span style="display:inline-flex;gap:12px"><a href="' . $painel . '" style="color:#ffb867;text-decoration:underline">Publicar ou voltar</a>'
		. '<a href="' . $sair . '" style="color:#c9c6ff;text-decoration:underline">Sair da prévia</a></span></div>';
	$pos = strripos( $html, '</body>' );
	return false === $pos ? $html . $barra : substr( $html, 0, $pos ) . $barra . substr( $html, $pos );
}
