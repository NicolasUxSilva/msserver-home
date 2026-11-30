<?php
/**
 * Suporte (Awesome Support) na identidade do site novo, junto com a prévia, a publicação e a volta ao
 * original deste plugin (docs/SUPORTE.md).
 *
 * As páginas de chamados continuam no WordPress: login, cadastro, nonces e sessão mudam a cada
 * visita e não podem virar páginas estáticas. Muda a aparência. Com o site novo publicado (ou na
 * prévia, só para quem a ativou), essas páginas saem com a casca do site novo (suporte/shell.html,
 * gerada no empacotamento: cabeçalho, abertura, rodapé, estilos e scripts) e o conteúdo do Awesome
 * Support dentro dela, com a interface do Awesome Support em português. No modo original, nada muda.
 *
 * Medição: nas páginas de suporte ficam as ferramentas que o WordPress já imprime em wp_head e
 * wp_footer (GTM, Google Ads, Meta, Clarity, RD Station e o agente do Leadster), como hoje. A casca
 * sai sem as do site novo (o empacotamento desliga o aviso de cookies dela), para nada contar em dobro.
 *
 * Mesmo funcionamento do plugin separado "MSSERVER — Suporte na identidade do site"
 * (wordpress/msserver-suporte), que fica dispensado. Se ele estiver ativo, este módulo não age.
 */

defined( 'ABSPATH' ) || exit;

/** Pasta com a casca e as traduções (gerada no empacotamento). */
define( 'MSSERVER_SN_SUPORTE', MSSERVER_SN_DIR . '/suporte' );

/**
 * Endereços (slugs) das páginas de suporte e o texto de apoio de cada uma. Ajustável pelo filtro
 * "msserver_sn_suporte_paginas" (ex.: se uma página mudar de endereço).
 *
 * @return array<string, array{titulo: string, intro: string}>
 */
function msserver_sn_suporte_paginas() {
	return apply_filters(
		'msserver_sn_suporte_paginas',
		array(
			'obter-suporte'  => array(
				'titulo' => 'Obter suporte',
				'intro'  => 'Abra e acompanhe chamados de suporte técnico. Entre com a sua conta ou crie um cadastro para começar.',
			),
			'enviar-chamado' => array(
				'titulo' => 'Enviar chamado',
				'intro'  => 'Descreva o problema e envie o chamado para a equipe técnica da MSSERVER.',
			),
			'meus-chamados'  => array(
				'titulo' => 'Meus chamados',
				'intro'  => 'Acompanhe o andamento dos chamados que você abriu e responda à equipe.',
			),
		)
	);
}

/** O plugin separado do suporte está ativo? (então ele cuida das páginas) */
function msserver_sn_suporte_separado_ativo() {
	return function_exists( 'msserver_suporte_paginas' );
}

/** Só a prévia (o site ainda não foi publicado e este navegador ativou a prévia). */
function msserver_sn_suporte_so_previa() {
	$estado = msserver_sn_estado();
	return 'publicado' !== $estado['modo'] && msserver_sn_previa_ativa( $estado );
}

/** A identidade nova vale nesta requisição? (publicado, ou prévia neste navegador) */
function msserver_sn_suporte_ligado() {
	static $cache = null;
	if ( msserver_sn_suporte_separado_ativo() ) {
		return false;
	}
	if ( null !== $cache ) {
		return $cache;
	}
	$estado = msserver_sn_estado();
	$ligado = ! msserver_sn_desligado_por_config()
		&& is_readable( MSSERVER_SN_SUPORTE . '/shell.html' )
		&& ( 'publicado' === $estado['modo'] || msserver_sn_previa_ativa( $estado ) );
	// Guardado só depois que todos os plugins carregaram (o separado pode carregar depois deste).
	if ( did_action( 'plugins_loaded' ) ) {
		$cache = $ligado;
	}
	return $ligado;
}

/**
 * Dados da página de suporte atual, ou null quando não é uma página de suporte (ou a identidade nova
 * não vale nesta requisição).
 *
 * @return array{titulo: string, intro: string, tipo: string}|null
 */
function msserver_sn_suporte_atual() {
	if ( is_admin() || ! msserver_sn_suporte_ligado() ) {
		return null;
	}
	if ( is_singular( 'ticket' ) ) {
		return array(
			'titulo' => single_post_title( '', false ),
			'intro'  => 'Acompanhe e responda este chamado.',
			'tipo'   => 'chamado',
		);
	}
	if ( is_page() ) {
		$pagina = get_queried_object();
		$mapa   = msserver_sn_suporte_paginas();
		if ( $pagina instanceof WP_Post && isset( $mapa[ $pagina->post_name ] ) ) {
			return $mapa[ $pagina->post_name ] + array( 'tipo' => 'pagina' );
		}
	}
	return null;
}

// Modelo próprio nas páginas de suporte.
add_filter(
	'template_include',
	function ( $template ) {
		return msserver_sn_suporte_atual() ? MSSERVER_SN_DIR . '/templates/suporte.php' : $template;
	},
	99
);

/**
 * Estilos e scripts do tema e de outros plugins saem das páginas de suporte; ficam os do WordPress
 * (wp-includes) e os do Awesome Support. Os códigos impressos direto em wp_head e wp_footer (medição,
 * Leadster) não passam por aqui e continuam.
 */
function msserver_sn_suporte_limpa_fila( WP_Dependencies $fila ) {
	foreach ( $fila->queue as $handle ) {
		$item         = $fila->registered[ $handle ] ?? null;
		$src          = $item && is_string( $item->src ) ? $item->src : '';
		$de_terceiros = false !== strpos( $src, '/wp-content/themes/' ) || ( false !== strpos( $src, '/wp-content/plugins/' ) && false === strpos( $src, '/awesome-support/' ) );
		// Estilos globais do editor de blocos (cores e fontes do tema) também saem.
		$estilo_do_tema = in_array( $handle, array( 'global-styles', 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'core-block-supports' ), true );
		if ( $de_terceiros || $estilo_do_tema ) {
			$fila->dequeue( $handle );
		}
	}
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! msserver_sn_suporte_atual() ) {
			return;
		}
		msserver_sn_suporte_limpa_fila( wp_styles() );
		msserver_sn_suporte_limpa_fila( wp_scripts() );
	},
	PHP_INT_MAX
);

/**
 * Conteúdo do Awesome Support da página: os shortcodes do sistema de chamados que a página usa
 * (também quando estão dentro do Elementor), sem os blocos de layout do construtor de páginas. Sem
 * shortcode conhecido, o conteúdo normal da página.
 */
function msserver_sn_suporte_conteudo() {
	$atual = msserver_sn_suporte_atual();
	if ( ! $atual ) {
		return '';
	}
	if ( 'chamado' === $atual['tipo'] ) {
		// No chamado, o Awesome Support monta a conversa pelo filtro the_content.
		ob_start();
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		return ob_get_clean();
	}
	$pagina = get_queried_object();
	$fonte  = $pagina->post_content . ' ' . (string) get_post_meta( $pagina->ID, '_elementor_data', true );
	if ( preg_match_all( '/\[(ticket-submit|tickets)\b[^\]]*\]/', wp_unslash( $fonte ), $m ) ) {
		return implode( '', array_map( 'do_shortcode', array_unique( $m[0] ) ) );
	}
	setup_postdata( $pagina );
	$html = apply_filters( 'the_content', $pagina->post_content );
	wp_reset_postdata();
	return $html;
}

/**
 * Português nas telas do Awesome Support (o WordPress de msserver.com.br está em inglês), junto com a
 * identidade nova. Respeita uma tradução já carregada.
 */
add_filter(
	'gettext_awesome-support',
	function ( $traducao, $texto ) {
		static $mapa = null;
		if ( $traducao !== $texto || ! msserver_sn_suporte_ligado() ) {
			return $traducao;
		}
		if ( null === $mapa ) {
			$arquivo = MSSERVER_SN_SUPORTE . '/traducoes-awesome-support.php';
			$mapa    = is_readable( $arquivo ) ? (array) require $arquivo : array();
		}
		return $mapa[ $texto ] ?? $traducao;
	},
	10,
	2
);
