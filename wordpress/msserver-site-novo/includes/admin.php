<?php
/**
 * Painel do plugin (menu "Site novo"): prévia, conferências, publicar e voltar ao site original.
 * Todas as ações exigem a permissão de administrador (manage_options) e um nonce próprio.
 */

defined( 'ABSPATH' ) || exit;

const MSSERVER_SN_ACOES = array( 'previa_entrar', 'previa_sair', 'publicar', 'original', 'novo_link' );

function msserver_sn_admin_iniciar() {
	add_action( 'admin_menu', 'msserver_sn_admin_menu' );
	foreach ( MSSERVER_SN_ACOES as $acao ) {
		add_action( 'admin_post_msserver_sn_' . $acao, 'msserver_sn_admin_acao' );
	}
	add_action( 'admin_notices', 'msserver_sn_admin_aviso_global' );
	add_filter( 'plugin_action_links_' . plugin_basename( MSSERVER_SN_ARQUIVO ), 'msserver_sn_admin_link_plugin' );
}

function msserver_sn_admin_menu() {
	add_menu_page( 'Site novo MSSERVER', 'Site novo', 'manage_options', 'msserver-site-novo', 'msserver_sn_admin_pagina', 'dashicons-admin-site-alt3', 3 );
}

function msserver_sn_admin_link_plugin( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=msserver-site-novo' ) ) . '">Abrir painel</a>' );
	return $links;
}

/** Aviso em todo o painel enquanto o site novo estiver publicado (ou desligado pelo wp-config). */
function msserver_sn_admin_aviso_global() {
	if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'msserver-site-novo' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( msserver_sn_desligado_por_config() ) {
		echo '<div class="notice notice-warning"><p><strong>Site novo MSSERVER:</strong> desligado pelo wp-config.php (MSSERVER_SITE_NOVO_DESLIGADO). O site original está no ar.</p></div>';
	} elseif ( 'publicado' === msserver_sn_estado()['modo'] ) {
		echo '<div class="notice notice-info"><p><strong>Site novo MSSERVER publicado.</strong> <a href="' . esc_url( admin_url( 'admin.php?page=msserver-site-novo' ) ) . '">Painel do site novo</a> (prévia, voltar ao site original).</p></div>';
	}
}

/** Trata os botões do painel (admin-post.php). */
function msserver_sn_admin_acao() {
	$acao = isset( $_REQUEST['action'] ) ? substr( sanitize_key( wp_unslash( $_REQUEST['action'] ) ), strlen( 'msserver_sn_' ) ) : '';
	if ( ! in_array( $acao, MSSERVER_SN_ACOES, true ) || ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sem permissão para esta ação.', 403 );
	}
	check_admin_referer( 'msserver_sn_' . $acao );
	$estado = msserver_sn_estado();
	if ( '' === $estado['token'] ) {
		$estado['token'] = msserver_sn_novo_token();
		msserver_sn_salvar( $estado, 'Link de prévia criado' );
	}
	$volta = admin_url( 'admin.php?page=msserver-site-novo' );

	switch ( $acao ) {
		case 'previa_entrar':
			msserver_sn_cookie_previa( $estado['token'] );
			wp_safe_redirect( home_url( '/' ) );
			exit;
		case 'previa_sair':
			msserver_sn_cookie_previa( '' );
			$volta = add_query_arg( 'msserver-sn', 'previa-desligada', $volta );
			break;
		case 'publicar':
			if ( ! msserver_sn_pode_publicar() ) {
				$volta = add_query_arg( 'msserver-sn', 'bloqueado', $volta );
				break;
			}
			$estado['modo'] = 'publicado';
			msserver_sn_salvar( $estado, 'Site novo publicado' );
			$volta = add_query_arg( 'msserver-sn', 'publicado', $volta );
			break;
		case 'original':
			$estado['modo'] = 'original';
			msserver_sn_salvar( $estado, 'Voltou ao site original' );
			$volta = add_query_arg( 'msserver-sn', 'original', $volta );
			break;
		case 'novo_link':
			$estado['token'] = msserver_sn_novo_token();
			msserver_sn_salvar( $estado, 'Novo link de prévia (os anteriores deixaram de valer)' );
			msserver_sn_cookie_previa( '' );
			$volta = add_query_arg( 'msserver-sn', 'novo-link', $volta );
			break;
	}
	wp_safe_redirect( $volta );
	exit;
}

/** Formulário de um botão do painel. */
function msserver_sn_admin_botao( string $acao, string $rotulo, string $classe = 'button', string $confirmar = '', bool $desabilitado = false ) {
	$extra = $confirmar ? ' onsubmit="return confirm(' . esc_attr( wp_json_encode( $confirmar ) ) . ');"' : '';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:0 8px 8px 0"' . $extra . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- $extra escapado acima.
	echo '<input type="hidden" name="action" value="' . esc_attr( 'msserver_sn_' . $acao ) . '">';
	wp_nonce_field( 'msserver_sn_' . $acao );
	echo '<button type="submit" class="' . esc_attr( $classe ) . '"' . ( $desabilitado ? ' disabled' : '' ) . '>' . esc_html( $rotulo ) . '</button>';
	echo '</form>';
}

/**
 * Resumo do que o site novo assume ao ser publicado, agrupado.
 *
 * @return array<string, int>
 */
function msserver_sn_admin_resumo_rotas(): array {
	$grupos = array(
		'Home, institucionais, orçamento, carrinho e finalização' => 0,
		'Catálogo e categorias (com paginação)'                    => 0,
		'Páginas de produto'                                       => 0,
		'Soluções e landings (Cloud, Servidores Físicos)'          => 0,
		'Blog (listagem, categorias e artigos)'                    => 0,
		'Outras páginas (cases, política de privacidade)'          => 0,
		'Arquivos (busca, sitemap do site, robots.txt, ícones)'    => 0,
	);
	$solucoes = array( '/nuvem-privada/', '/extencao-de-garantia/', '/backup-em-nuvem/', '/consultoria-em-implantacao-de-servidores/', '/solucoes-cloud/', '/servidores-fisicos/' );
	$base     = array( '/', '/sobre/', '/orcamento/', '/carrinho/', '/finalizar-compra/' );
	foreach ( array_keys( msserver_sn_rotas() ) as $r ) {
		if ( '/' !== substr( $r, -1 ) ) {
			$g = 'Arquivos (busca, sitemap do site, robots.txt, ícones)';
		} elseif ( in_array( $r, $base, true ) ) {
			$g = 'Home, institucionais, orçamento, carrinho e finalização';
		} elseif ( 0 === strpos( $r, '/servidores/' ) || 0 === strpos( $r, '/categoria-produto/' ) ) {
			$g = 'Catálogo e categorias (com paginação)';
		} elseif ( 0 === strpos( $r, '/servidor/' ) ) {
			$g = 'Páginas de produto';
		} elseif ( in_array( $r, $solucoes, true ) ) {
			$g = 'Soluções e landings (Cloud, Servidores Físicos)';
		} elseif ( in_array( $r, array( '/cases-de-sucesso/', '/politica-de-privacidade/' ), true ) ) {
			$g = 'Outras páginas (cases, política de privacidade)';
		} else {
			$g = 'Blog (listagem, categorias e artigos)';
		}
		++$grupos[ $g ];
	}
	return $grupos;
}

function msserver_sn_admin_pagina() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$estado     = msserver_sn_estado();
	$build      = msserver_sn_build();
	$publicado  = 'publicado' === $estado['modo'];
	$desligado  = msserver_sn_desligado_por_config();
	$previa     = msserver_sn_previa_ativa( $estado );
	$checks     = msserver_sn_conferencias();
	$pode       = msserver_sn_pode_publicar();
	$link       = '' !== $estado['token'] ? add_query_arg( 'msserver-previa', $estado['token'], home_url( '/' ) ) : '';
	$mensagens  = array(
		'publicado'        => array( 'success', 'Site novo publicado. Confira as páginas principais e, se precisar, use "Voltar ao site original".' ),
		'original'         => array( 'success', 'O site original voltou ao ar. O site novo continua disponível na prévia.' ),
		'previa-desligada' => array( 'info', 'Prévia desligada neste navegador.' ),
		'novo-link'        => array( 'success', 'Novo link de prévia criado. Os links anteriores deixaram de valer.' ),
		'bloqueado'        => array( 'error', 'Não foi possível publicar: há uma conferência obrigatória com problema (veja abaixo).' ),
	);
	$msg = isset( $_GET['msserver-sn'] ) ? sanitize_key( wp_unslash( $_GET['msserver-sn'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap msserver-sn">
		<h1>Site novo MSSERVER</h1>
		<?php if ( isset( $mensagens[ $msg ] ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $mensagens[ $msg ][0] ); ?> is-dismissible"><p><?php echo esc_html( $mensagens[ $msg ][1] ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">No ar agora</h2>
			<?php if ( $desligado ) : ?>
				<p style="font-size:15px"><strong>Site original (WordPress).</strong> O site novo está desligado pelo <code>wp-config.php</code> (<code>MSSERVER_SITE_NOVO_DESLIGADO</code>): nem a prévia funciona. Remova a linha para voltar a usar este painel.</p>
			<?php elseif ( $publicado ) : ?>
				<p style="font-size:15px"><span class="dashicons dashicons-yes-alt" style="color:#008a20"></span> <strong>Site novo publicado</strong> para todos os visitantes.</p>
			<?php else : ?>
				<p style="font-size:15px"><span class="dashicons dashicons-wordpress"></span> <strong>Site original (WordPress)</strong> para todos os visitantes. O site novo só aparece para quem está com a prévia ativa.</p>
			<?php endif; ?>
			<p class="description">
				Pacote: gerado em <?php echo esc_html( isset( $build['gerado_em'] ) ? wp_date( 'd/m/Y H:i', strtotime( (string) $build['gerado_em'] ) ) : '—' ); ?>
				· commit <?php echo esc_html( $build['commit'] ?? '—' ); ?>
				· <?php echo esc_html( (string) ( $build['paginas'] ?? 0 ) ); ?> páginas
				· catálogo de <?php echo esc_html( $build['dados']['catalogo'] ?? '—' ); ?>
				· blog de <?php echo esc_html( $build['dados']['blog'] ?? '—' ); ?>
			</p>
		</div>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">1. Prévia</h2>
			<p>Veja o site novo inteiro neste navegador, com os dados reais da loja (carrinho, formulários e suporte funcionam como no ar). Os visitantes continuam vendo o site original. Na prévia, uma faixa no canto da tela lembra que é uma prévia.</p>
			<?php
			if ( $publicado ) {
				echo '<p><em>O site novo já está publicado: a prévia não é necessária.</em></p>';
			} elseif ( $previa ) {
				echo '<p><strong>A prévia está ativa neste navegador.</strong> <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">Abrir o site</a></p>';
				msserver_sn_admin_botao( 'previa_sair', 'Sair da prévia' );
			} else {
				msserver_sn_admin_botao( 'previa_entrar', 'Ver prévia do site novo', 'button button-primary', '', $desligado );
			}
			?>
			<?php if ( $link && ! $publicado ) : ?>
				<p style="margin-top:12px"><strong>Link de prévia para a equipe</strong> (abre o site novo no navegador de quem clicar, por 7 dias, sem precisar de login):</p>
				<p><input type="text" readonly value="<?php echo esc_attr( $link ); ?>" class="large-text code" onclick="this.select()"></p>
				<?php msserver_sn_admin_botao( 'novo_link', 'Gerar novo link (cancela os anteriores)', 'button', 'Os links de prévia já enviados deixarão de funcionar. Continuar?' ); ?>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">2. Conferências antes de publicar</h2>
			<table class="widefat striped" style="border:0">
				<tbody>
				<?php foreach ( $checks as $c ) : ?>
					<?php
					$icone = $c['ok'] ? 'yes-alt' : ( 'bloqueia' === $c['nivel'] ? 'dismiss' : 'warning' );
					$cor   = $c['ok'] ? '#008a20' : ( 'bloqueia' === $c['nivel'] ? '#d63638' : '#dba617' );
					?>
					<tr>
						<td style="width:26px"><span class="dashicons dashicons-<?php echo esc_attr( $icone ); ?>" style="color:<?php echo esc_attr( $cor ); ?>"></span></td>
						<td><strong><?php echo esc_html( $c['titulo'] ); ?></strong><?php echo 'bloqueia' === $c['nivel'] ? ' <span class="description">(obrigatória)</span>' : ''; ?><br><?php echo esc_html( $c['texto'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">3. <?php echo $publicado ? 'Voltar ao site original' : 'Publicar'; ?></h2>
			<?php if ( $publicado ) : ?>
				<p>Volta o site original do WordPress para todos os visitantes, na hora. O site novo continua no plugin, disponível na prévia.</p>
				<?php msserver_sn_admin_botao( 'original', 'Voltar ao site original', 'button button-primary button-hero', 'Voltar ao site original agora? Os visitantes passam a ver o site do WordPress.' ); ?>
			<?php else : ?>
				<p>Troca, para todos os visitantes, as páginas do WordPress pelas do site novo (resumo abaixo). Nada é apagado nem alterado no WordPress: "Voltar ao site original" desfaz na hora.</p>
				<?php msserver_sn_admin_botao( 'publicar', 'Publicar site novo', 'button button-primary button-hero', 'Publicar o site novo para todos os visitantes agora?', ! $pode || $desligado ); ?>
				<?php if ( ! $pode ) : ?>
					<p style="color:#d63638">Há uma conferência obrigatória com problema: corrija antes de publicar.</p>
				<?php endif; ?>
			<?php endif; ?>

			<h3>O que o site novo assume</h3>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( msserver_sn_admin_resumo_rotas() as $grupo => $n ) : ?>
					<?php if ( $n ) : ?>
						<li><?php echo esc_html( $grupo ); ?>: <?php echo esc_html( (string) $n ); ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<h3>O que continua no WordPress</h3>
			<p>Painel (<code>/wp-admin/</code>), login, Minha conta, suporte e chamados (com o visual do site novo na prévia e depois de publicar), Aplicativo de Gestão, landings antigas e de campanha, a API da loja (<code>/wp-json/</code>, usada pelo carrinho novo), os envios dos formulários, o sitemap do All in One SEO e as postagens publicadas depois que este pacote foi gerado (até o próximo pacote).</p>
		</div>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">Histórico</h2>
			<?php if ( empty( $estado['historico'] ) ) : ?>
				<p>Nenhuma mudança registrada.</p>
			<?php else : ?>
				<table class="widefat striped" style="border:0">
					<tbody>
					<?php foreach ( array_slice( $estado['historico'], 0, 15 ) as $h ) : ?>
						<tr><td style="width:150px"><?php echo esc_html( wp_date( 'd/m/Y H:i', strtotime( (string) $h['quando'] ) ) ); ?></td><td><?php echo esc_html( (string) $h['acao'] ); ?></td><td style="width:140px"><?php echo esc_html( (string) $h['quem'] ); ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:860px">
			<h2 style="margin-top:0">Em caso de emergência</h2>
			<p>Se o painel não abrir, qualquer uma destas opções devolve o site original na hora:</p>
			<ol>
				<li>Desativar este plugin em <em>Plugins</em>;</li>
				<li>pelo FTP ou gerenciador de arquivos da hospedagem, renomear a pasta <code>wp-content/plugins/msserver-site-novo</code>;</li>
				<li>acrescentar ao <code>wp-config.php</code>: <code>define( 'MSSERVER_SITE_NOVO_DESLIGADO', true );</code></li>
			</ol>
		</div>
	</div>
	<?php
}
