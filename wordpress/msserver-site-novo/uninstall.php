<?php
/**
 * Desinstalação: apaga só a opção deste plugin (modo, token da prévia e histórico). Nada mais do
 * WordPress é tocado. Ao desinstalar, o site original continua no ar como sempre esteve.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'msserver_site_novo' );
