<?php
/**
 * Rendu du lien de téléchargement facultatif.
 *
 * @package Kekidi_Affiche
 */

defined( 'ABSPATH' ) || exit;

$article = (int) ( $block->context['postId'] ?? 0 );
if ( ! $article || 'post' !== get_post_type( $article ) ) {
	return;
}
$attachment = (int) get_post_meta( $article, '_kekidi_poster_id', true );
if ( $attachment <= 0 || 'attachment' !== get_post_type( $attachment ) || 'trash' === get_post_field( 'post_status', $attachment ) ||
	! in_array( get_post_mime_type( $attachment ), array( 'application/pdf', 'image/png', 'image/jpeg' ), true ) ) {
	return;
}
$url = wp_get_attachment_url( $attachment );
if ( ! $url ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'poster-sharing' ) ); ?>>
	<a class="poster-download" href="<?php echo esc_url( $url ); ?>" download>
		<span><?php esc_html_e( 'Télécharger l’affiche à imprimer', 'kekidi-affiche' ); ?></span>
		<svg class="poster-download-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-5-5 5 5 5-5M5 17v4h14v-4"/></svg>
	</a>
</div>
