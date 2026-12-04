<?php
/**
 * Render post header (for post/archive/home/search)
 *
 * @param $post_id Integer Passed if post header retrieved via AJAX.
 *
 * @since 1.0
 */
function bricks_render_post_header( $post_id = '' ) {
	$global_settings = Bricks\Database::$global_settings;

	$post_id = is_numeric( $post_id ) ? $post_id : get_the_ID();
	$post_image_url = '';

	if ( has_post_thumbnail( $post_id ) ) {
		$post_image_url = get_the_post_thumbnail_url( $post_id, BRICKS_DEFAULT_IMAGE_SIZE );
	}
	?>

	<div class="bricks-post-header-wrapper">
		<?php if ( $post_image_url ) { echo '<div class="post-image" style="background-image: url(' . esc_url( $post_image_url ) . ')"></div>'; } ?>

		<div class="bricks-post-header-inner bricks-container">
			<?php
			$post_title = new Bricks\Element_Post_Title;
			$post_title->load();
			$post_title->init();

			$post_meta = new Bricks\Element_Post_Meta( [
				'settings' => [
					'meta' => [
						['dynamicData' => '{author_name}'],
						['dynamicData' => '{post_date}'],
						['dynamicData' => '{post_comments}'],
					],
					'separator' => '&middot;',
				]
			] );

			$post_meta->load();

			$post_meta->init();
			?>
		</div>
	</div>
<?php }
