<?php
/**
 * Estado do plugin: modo (original ou publicado), token da prévia, histórico de mudanças e dados do
 * build que veio no pacote.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Estado salvo (opção msserver_site_novo).
 *
 * @return array{modo: string, token: string, historico: array<int, array{quando: string, quem: string, acao: string}>}
 */
function msserver_sn_estado() {
	$e = get_option( MSSERVER_SN_OPCAO );
	if ( ! is_array( $e ) ) {
		$e = array();
	}
	return array(
		'modo'      => ( isset( $e['modo'] ) && 'publicado' === $e['modo'] ) ? 'publicado' : 'original',
		'token'     => isset( $e['token'] ) && is_string( $e['token'] ) && strlen( $e['token'] ) >= 32 ? $e['token'] : '',
		'historico' => isset( $e['historico'] ) && is_array( $e['historico'] ) ? $e['historico'] : array(),
	);
}

/** Grava o estado; registra a ação no histórico (as 30 últimas). */
function msserver_sn_salvar( array $estado, string $acao ) {
	$usuario = function_exists( 'wp_get_current_user' ) ? wp_get_current_user() : null;
	array_unshift(
		$estado['historico'],
		array(
			'quando' => gmdate( 'c' ),
			'quem'   => $usuario && ! empty( $usuario->user_login ) ? $usuario->user_login : '—',
			'acao'   => $acao,
		)
	);
	$estado['historico'] = array_slice( $estado['historico'], 0, 30 );
	update_option( MSSERVER_SN_OPCAO, $estado, true );
}

/** Token novo para a prévia (64 caracteres hexadecimais). */
function msserver_sn_novo_token() {
	return bin2hex( random_bytes( 32 ) );
}

/**
 * Na ativação: modo original (o site original continua no ar) e um token de prévia. Vale também ao
 * reativar: se o plugin foi desativado com o site novo publicado (por exemplo, numa emergência), ele
 * não volta a publicar sozinho — publicar é sempre uma ação no painel. Atualizar o plugin (enviar uma
 * versão nova) não passa por aqui e mantém o modo.
 */
function msserver_sn_ativar() {
	$estado         = msserver_sn_estado();
	$estado['modo'] = 'original';
	if ( '' === $estado['token'] ) {
		$estado['token'] = msserver_sn_novo_token();
	}
	msserver_sn_salvar( $estado, 'Plugin ativado (site original no ar)' );
}

/** Desligado de emergência pelo wp-config.php? */
function msserver_sn_desligado_por_config() {
	return defined( 'MSSERVER_SITE_NOVO_DESLIGADO' ) && MSSERVER_SITE_NOVO_DESLIGADO;
}

/**
 * Páginas e arquivos do build: caminho do site => arquivo dentro de site/.
 *
 * @return array<string, string>
 */
function msserver_sn_rotas() {
	static $rotas = null;
	if ( null === $rotas ) {
		$arquivo = MSSERVER_SN_DIR . '/rotas.php';
		$rotas   = is_readable( $arquivo ) ? (array) require $arquivo : array();
	}
	return $rotas;
}

/**
 * Dados do build (gerados no empacotamento): data, commit, páginas, rastreamento, prefixo dos arquivos.
 *
 * @return array<string, mixed>
 */
function msserver_sn_build() {
	static $build = null;
	if ( null === $build ) {
		$arquivo = MSSERVER_SN_DIR . '/build.json';
		$build   = is_readable( $arquivo ) ? json_decode( (string) file_get_contents( $arquivo ), true ) : null;
		if ( ! is_array( $build ) ) {
			$build = array();
		}
	}
	return $build;
}

/**
 * Conferências antes de publicar. "bloqueia" impede a publicação (o site novo não funcionaria);
 * "aviso" é para decidir com conhecimento.
 *
 * @return array<int, array{nivel: string, ok: bool, titulo: string, texto: string}>
 */
function msserver_sn_conferencias() {
	$build  = msserver_sn_build();
	$itens  = array();
	$rotas  = msserver_sn_rotas();

	$itens[] = array(
		'nivel'  => 'bloqueia',
		'ok'     => count( $rotas ) > 0 && is_readable( MSSERVER_SN_SITE . '/index.html' ),
		'titulo' => 'Arquivos do site novo no plugin',
		'texto'  => count( $rotas ) > 0 ? sprintf( '%d endereços no pacote.', count( $rotas ) ) : 'A pasta site/ ou a lista de páginas (rotas.php) não está no plugin. Reenvie o pacote completo.',
	);

	// Imagens, fontes e scripts apontam para /wp-content/plugins/msserver-site-novo/site: o plugin
	// precisa estar exatamente nessa pasta.
	$esperado = isset( $build['prefixo'] ) ? (string) $build['prefixo'] : '';
	$real     = (string) wp_parse_url( plugins_url( 'site', MSSERVER_SN_ARQUIVO ), PHP_URL_PATH );
	$itens[]  = array(
		'nivel'  => 'bloqueia',
		'ok'     => '' !== $esperado && untrailingslashit( $real ) === untrailingslashit( $esperado ),
		'titulo' => 'Pasta do plugin',
		'texto'  => sprintf( 'Os arquivos do site novo são carregados de %s; o plugin está em %s.', $esperado ? $esperado : '(não informado)', $real ),
	);

	$home    = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$itens[] = array(
		'nivel'  => 'bloqueia',
		'ok'     => '' === trim( $home, '/' ),
		'titulo' => 'WordPress na raiz do domínio',
		'texto'  => 'O site novo usa endereços a partir da raiz (/servidores/, /blog/…). Instalação em subpasta não é suportada.',
	);

	$links   = (string) get_option( 'permalink_structure' );
	$itens[] = array(
		'nivel'  => 'aviso',
		'ok'     => '' !== $links && '/' === substr( $links, -1 ),
		'titulo' => 'Links permanentes terminados em barra',
		'texto'  => 'Os endereços do site novo terminam em barra (/sobre/), como os do WordPress hoje.',
	);

	// Meios de pagamento habilitados no WooCommerce (configuração; "disponíveis" depende do carrinho e
	// não deve ser consultado no painel). O plugin de orçamento, se ativo, já impede o pagamento.
	$pagamento_ativo = false;
	if ( function_exists( 'WC' ) && WC() && method_exists( WC(), 'payment_gateways' ) && ! function_exists( 'msserver_orcamento_mensagem' ) ) {
		foreach ( (array) WC()->payment_gateways()->payment_gateways() as $gateway ) {
			if ( isset( $gateway->enabled ) && 'yes' === $gateway->enabled ) {
				$pagamento_ativo = true;
				break;
			}
		}
	}
	$itens[] = array(
		'nivel'  => 'aviso',
		'ok'     => ! $pagamento_ativo,
		'titulo' => 'Pagamento online',
		'texto'  => $pagamento_ativo
			? 'O WooCommerce ainda oferece pagamento online. O site novo não leva ao pagamento, mas o checkout do WordPress continua acessível por fora. Recomendado: o plugin "MSSERVER — Orçamento sem pagamento online" (docs/SEGURANCA-WORDPRESS.md).'
			: 'Nenhum meio de pagamento online oferecido (ou o plugin de orçamento está ativo).',
	);

	$rastreio = ! empty( $build['rastreamento'] );
	$itens[]  = array(
		'nivel'  => 'aviso',
		'ok'     => $rastreio,
		'titulo' => 'Medição (GTM, Google Ads, Meta, Clarity, RD Station)',
		'texto'  => $rastreio
			? 'Este pacote inclui as ferramentas de medição, carregadas depois do consentimento de cookies.'
			: 'Este pacote foi gerado SEM as ferramentas de medição. Publicado, as páginas do site novo não enviam dados ao GTM, Google Ads, Meta, Clarity e RD Station até um pacote com medição aprovada (docs/TRACKING.md).',
	);

	$leadster = ! empty( $build['leadster'] );
	$itens[]  = array(
		'nivel'  => 'aviso',
		'ok'     => $leadster,
		'titulo' => 'Agente de atendimento do Leadster ("Ana")',
		'texto'  => $leadster
			? 'Este pacote inclui o agente do Leadster, com o mesmo código e a mesma conta do site atual. Quando e em que telas ele aparece continua sendo decidido no painel do Leadster.'
			: 'Este pacote foi gerado SEM o agente do Leadster (PUBLIC_LEADSTER=false). Publicado, o agente some das páginas do site novo.',
	);

	$casca    = is_readable( MSSERVER_SN_DIR . '/suporte/shell.html' );
	$separado = function_exists( 'msserver_suporte_paginas' );
	$itens[]  = array(
		'nivel'  => 'aviso',
		'ok'     => $casca && ! $separado,
		'titulo' => 'Suporte na identidade nova',
		'texto'  => $separado
			? 'O plugin separado "MSSERVER — Suporte na identidade do site" está ativo: ele muda o suporte para todos os visitantes, mesmo com o site original. Desative-o; este plugin já leva o suporte junto com a prévia, a publicação e a volta ao original.'
			: ( $casca
				? 'Incluído neste plugin: Obter suporte, Enviar chamado, Meus chamados e cada chamado saem com o visual do site novo na prévia e depois de publicar; o funcionamento (login, cadastro, envio e respostas) continua com o Awesome Support. Voltando ao original, o suporte volta ao tema atual.'
				: 'Este pacote não tem a casca do suporte: as páginas de chamados continuam com o tema atual do WordPress. Gere o pacote de novo (npm run build:site-novo).' ),
	);

	return $itens;
}

/** Pode publicar? (nenhuma conferência bloqueante falhou) */
function msserver_sn_pode_publicar() {
	foreach ( msserver_sn_conferencias() as $c ) {
		if ( 'bloqueia' === $c['nivel'] && ! $c['ok'] ) {
			return false;
		}
	}
	return true;
}
