<?php
/**
 * Minimal Page Template
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="beyondresad-clean-canvas">
	<div class="beyondresad-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'beyondresad-clean-content' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</section>
<?php
get_footer();
