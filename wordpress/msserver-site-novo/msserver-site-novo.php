<?php
/**
 * Plugin Name:       MSSERVER — Site novo
 * Description:       Publica o site novo da MSSERVER (home, catálogo, produtos, carrinho, finalização de orçamento, soluções, landings, blog, cases e demais páginas reconstruídas) dentro deste WordPress, com as páginas de suporte na identidade nova. Comece pela prévia, que só você ou quem receber o link de prévia vê; depois publique para todos. "Voltar ao site original" desfaz na hora. O conteúdo do WordPress não é alterado.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            MSSERVER
 * Text Domain:       msserver-site-novo
 *
 * Como funciona (docs/PLUGIN-PUBLICACAO.md no repositório do site):
 *  - O build do site novo vem dentro do plugin (pasta site/). Imagens, fontes e scripts são servidos
 *    direto pelo servidor a partir dessa pasta; as páginas, pelo plugin.
 *  - O plugin responde por um endereço só quando ele está na lista de páginas do build (rotas.php),
 *    a requisição é GET ou HEAD e não tem parâmetro do WordPress (?s=, ?p=, ?wc-ajax= etc.) — as mesmas
 *    regras do roteamento por nginx (docs/ROTEAMENTO.md). Todo o resto continua no WordPress:
 *    /wp-admin/, /wp-json/ (Store API do carrinho), formulários, login, conta, suporte, páginas que
 *    não foram reconstruídas e postagens publicadas depois do build.
 *  - Suporte (Awesome Support): as páginas continuam no WordPress, mas, publicado o site novo (ou na
 *    prévia), saem com o cabeçalho, o rodapé e o visual dele (includes/suporte.php).
 *  - Modos: "original" (padrão; ninguém vê o site novo, a não ser quem ativou a prévia) e "publicado"
 *    (todos veem). A prévia vale por navegador (cookie), pelo botão do painel ou pelo link de prévia.
 *  - Emergência: define( 'MSSERVER_SITE_NOVO_DESLIGADO', true ); no wp-config.php desliga tudo (o
 *    site volta a ser 100% WordPress), mesmo publicado. Desativar o plugin tem o mesmo efeito.
 */

defined( 'ABSPATH' ) || exit;

define( 'MSSERVER_SN_VERSAO', '1.0.0' );
define( 'MSSERVER_SN_DIR', __DIR__ );
define( 'MSSERVER_SN_ARQUIVO', __FILE__ );
/** Pasta do build dentro do plugin. */
define( 'MSSERVER_SN_SITE', __DIR__ . '/site' );
/** Nome da opção com o modo, o token da prévia e o histórico. */
define( 'MSSERVER_SN_OPCAO', 'msserver_site_novo' );
/** Cookie da prévia (guarda o token; vale enquanto o token não for trocado). */
define( 'MSSERVER_SN_COOKIE', 'msserver_site_novo_previa' );

require_once __DIR__ . '/includes/estado.php';
require_once __DIR__ . '/includes/roteador.php';
require_once __DIR__ . '/includes/admin.php';
require_once __DIR__ . '/includes/suporte.php';

// O roteador roda assim que os plugins são carregados: antes do tema, do Elementor e de qualquer
// redirecionamento do WordPress, para que as páginas do site novo saiam sem passar por eles.
add_action( 'plugins_loaded', 'msserver_sn_rotear', 0 );

if ( is_admin() ) {
	msserver_sn_admin_iniciar();
}

register_activation_hook( __FILE__, 'msserver_sn_ativar' );
