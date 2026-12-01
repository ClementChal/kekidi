<?php
/** Vérifie la métadonnée et le rendu du bloc sur une installation de test. */

$assert = static function ( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
};

$name = 'kekidi/poster-download';
$key  = '_kekidi_poster_id';
$assert( WP_Block_Type_Registry::get_instance()->is_registered( $name ), 'Bloc de téléchargement absent.' );
$post = wp_insert_post( array( 'post_title' => 'Test du téléchargement', 'post_status' => 'draft' ), true );
$assert( is_int( $post ) && $post > 0, 'Article temporaire absent.' );
$media = array();
try {
	$create = static function ( string $filename, string $mime ) use ( &$media, $assert ): int {
		$id = wp_insert_attachment(
			array( 'guid' => home_url( '/wp-content/uploads/' . $filename ), 'post_title' => $filename, 'post_mime_type' => $mime ),
			false,
			0,
			true
		);
		$assert( is_int( $id ) && $id > 0, 'Média temporaire absent.' );
		$media[] = $id;
		return $id;
	};
	$render = static function () use ( $post, $name ): string {
		$block = new WP_Block( parse_blocks( "<!-- wp:$name /-->" )[0], array( 'postId' => $post ) );
		return $block->render();
	};

	$assert( '' === $render(), 'Aucun HTML sans affiche.' );
	$rest = static function ( int $id ) use ( $post, $key ): WP_REST_Response {
		$request = new WP_REST_Request( 'POST', "/wp/v2/posts/$post" );
		$request->set_body_params( array( 'meta' => array( $key => $id ) ) );
		return rest_do_request( $request );
	};
	$pdf = $create( 'kekidi-test-affiche.pdf', 'application/pdf' );
	$assert( 200 === $rest( $pdf )->get_status(), 'Enregistrement REST du PDF impossible.' );
	$assert( $pdf === (int) get_post_meta( $post, $key, true ), 'Média associé incorrect.' );
	$assert( false !== strpos( $render(), wp_get_attachment_url( $pdf ) ) && false !== strpos( $render(), ' download' ), 'Lien de téléchargement absent.' );

	$png = $create( 'kekidi-test-affiche.png', 'image/png' );
	$assert( 200 === $rest( $png )->get_status() && false !== strpos( $render(), wp_get_attachment_url( $png ) ), 'Remplacement par une image impossible.' );
	wp_delete_attachment( $png, true );
	$assert( '' === $render(), 'Un média supprimé ne doit produire aucun HTML.' );
	$text = $create( 'kekidi-test-affiche.txt', 'text/plain' );
	$assert( 200 === $rest( $text )->get_status() && '' === $render(), 'Un format non pris en charge ne doit pas être affiché.' );
	$assert( 200 === $rest( $pdf )->get_status() && 200 === $rest( 0 )->get_status() && '' === $render(), 'Retrait de l’affiche impossible.' );

	$user = get_current_user_id();
	wp_set_current_user( 0 );
	try {
		$assert( 401 === $rest( $pdf )->get_status(), 'Le visiteur ne doit pas modifier l’affiche.' );
	} finally {
		wp_set_current_user( $user );
	}
} finally {
	foreach ( $media as $id ) {
		wp_delete_attachment( $id, true );
	}
	wp_delete_post( $post, true );
}

WP_CLI::success( 'Affiche : association, téléchargement, remplacement, retrait et permissions vérifiés.' );
