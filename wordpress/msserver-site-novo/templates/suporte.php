<?php
/**
 * Modelo das páginas de suporte: a casca do site novo (suporte/shell.html) com o conteúdo do Awesome
 * Support (includes/suporte.php).
 *
 * Ordem das chamadas como num tema: wp_head(), conteúdo, wp_footer(). Cada parte é capturada e
 * colocada no seu marcador da casca:
 *  - <meta name="msserver-wp-head">                 → wp_head() (título, SEO, estilos, scripts e medição)
 *  - %%MS_TITULO%% / %%MS_INTRO%%                   → título e texto de apoio da página
 *  - %%MS_CONTEUDO%%                                → formulários e listas do Awesome Support
 *  - <script … data-msserver-wp-footer></script>    → wp_footer()
 * Na prévia, a página não fica em cache e leva a faixa "Prévia do site novo".
 */

defined( 'ABSPATH' ) || exit;

$atual  = msserver_sn_suporte_atual();
$previa = msserver_sn_suporte_so_previa();
$casca  = (string) file_get_contents( MSSERVER_SN_SUPORTE . '/shell.html' );

if ( ! headers_sent() ) {
	header( 'X-Msserver-Origem: suporte' );
	if ( $previa ) {
		nocache_headers();
	}
}
if ( $previa && ! defined( 'DONOTCACHEPAGE' ) ) {
	define( 'DONOTCACHEPAGE', true );
}

ob_start();
wp_head();
$cabeca = ob_get_clean();

$conteudo = msserver_sn_suporte_conteudo();

ob_start();
wp_footer();
$rodape = ob_get_clean();

$html = strtr(
	$casca,
	array(
		'<meta name="msserver-wp-head">'                              => $cabeca,
		'%%MS_TITULO%%'                                               => esc_html( $atual['titulo'] ),
		'%%MS_INTRO%%'                                                => esc_html( $atual['intro'] ),
		'%%MS_CONTEUDO%%'                                             => $conteudo,
		'<script type="text/plain" data-msserver-wp-footer></script>' => $rodape,
	)
);

echo $previa ? msserver_sn_com_barra_previa( $html ) : $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- partes já escapadas ou geradas pelo WordPress.
