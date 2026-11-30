<?php
// Tema atual do WordPress (simulado): as páginas que o plugin não muda saem assim.
?><!doctype html><html lang="pt-BR"><head><title>WordPress original</title><?php if ( get_queried_object() ) { wp_head(); } ?></head><body><h1>WordPress original</h1><p><?php echo esc_html( $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI'] ); ?></p><?php if ( get_queried_object() ) { echo do_shortcode( '[ticket-submit]' ); wp_footer(); } ?></body></html>
