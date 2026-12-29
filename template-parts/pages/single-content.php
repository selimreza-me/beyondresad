<?php
/**
 * Single Blog Article Reader Template Part (v3.3.0)
 *
 * Renders the full reading experience: reading progress bar, unboxed metadata,
 * byline & share buttons, 16:9 featured media, sticky auto-generated Table of
 * Contents, drop-cap prose, tags, author bio card, prev/next & related posts.
 *
 * @package Beyondresad
 * @since   3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts = beyondresad_get_options();

$show_progress = ! empty( $opts['blog_single_show_progress'] );
$show_toc      = ! empty( $opts['blog_single_show_toc'] );
$show_share    = ! empty( $opts['blog_single_show_share'] );
$show_author   = ! empty( $opts['blog_single_show_author_box'] );
$show_related  = ! empty( $opts['blog_single_show_related'] );
$back_label    = trim( (string) ( $opts['blog_single_back_label'] ?? 'Back to all articles' ) );

$post_id      = get_the_ID();
$permalink    = get_permalink( $post_id );
$title        = get_the_title( $post_id );
$cats         = get_the_category( $post_id );
$primary_cat  = ! empty( $cats ) ? $cats[0]->name : __( 'Insights', 'beyondresad' );
$pub_date     = get_the_date( 'M j, Y', $post_id );
$raw_content  = get_post_field( 'post_content', $post_id );
$read_time    = beyondresad_estimate_read_time( $raw_content );
$excerpt_text = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '';
$tags         = get_the_tags( $post_id );

$blog_url = beyondresad_get_blog_page_url();

$author_name = trim( (string) ( $opts['blog_single_author_name'] ?? '' ) );
if ( '' === $author_name ) {
	$author_name = get_the_author();
}
$author_role = trim( (string) ( $opts['blog_single_author_role'] ?? 'Independent SEO & AI Search Consultant' ) );
$author_bio  = trim( (string) ( $opts['blog_single_author_bio'] ?? '' ) );
if ( '' === $author_bio ) {
	$author_bio = get_the_author_meta( 'description' );
}
$author_img  = beyondresad_safe_image_url( (string) ( $opts['blog_single_author_image_url'] ?? '' ) );
if ( '' === $author_img ) {
	$author_img = get_template_directory_uri() . '/assets/images/about-editorial.jpg';
}

$cover_url = '';
if ( has_post_thumbnail( $post_id ) ) {
	$cover_url = (string) get_the_post_thumbnail_url( $post_id, 'full' );
}
if ( '' === $cover_url ) {
	$cover_url = get_template_directory_uri() . '/assets/images/blog-featured-aeo.jpg';
}
$cover_caption = get_the_post_thumbnail_caption( $post_id );

$prev_post = get_previous_post();
$next_post = get_next_post();

$encoded_url   = rawurlencode( $permalink );
$encoded_title = rawurlencode( $title );

$related_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $post_id ),
	'ignore_sticky_posts' => true,
);
if ( ! empty( $cats ) ) {
	$related_args['cat'] = (int) $cats[0]->term_id;
}
$related_q = new WP_Query( $related_args );
if ( ! $related_q->have_posts() ) {
	unset( $related_args['cat'] );
	$related_q = new WP_Query( $related_args );
}

$fallback_images = array(
	'blog-technical-seo.jpg',
	'blog-ecommerce-seo.jpg',
	'blog-local-seo.jpg',
);
$theme_img_base = get_template_directory_uri() . '/assets/images/';
?>

<?php if ( $show_progress ) : ?>
	<div class="br-read-progress" aria-hidden="true">
		<div class="br-read-progress-bar" data-br-progress-bar></div>
	</div>
<?php endif; ?>

<article id="post-<?php echo esc_attr( (string) $post_id ); ?>" <?php post_class( 'br-article-page' ); ?>>
	<header class="br-article-header">
		<div class="beyondresad-container">
			<a href="<?php echo esc_url( $blog_url ); ?>" class="br-article-back">
				<span aria-hidden="true">&larr;</span>
				<span><?php echo esc_html( $back_label ); ?></span>
			</a>

			<div class="br-article-header-inner">
				<p class="br-blog-meta-line">
					<span class="br-blog-meta-accent"><?php echo esc_html( $primary_cat ); ?></span>
					<span aria-hidden="true">&middot;</span>
					<span class="br-tabular"><?php echo esc_html( $pub_date ); ?></span>
					<span aria-hidden="true">&middot;</span>
					<span class="br-tabular"><?php echo esc_html( $read_time ); ?></span>
				</p>

				<h1 class="br-article-title"><?php echo esc_html( $title ); ?></h1>

				<?php if ( '' !== $excerpt_text ) : ?>
					<p class="br-article-deck"><?php echo esc_html( $excerpt_text ); ?></p>
				<?php endif; ?>

				<div class="br-article-byline-row">
					<div class="br-article-byline">
						<img src="<?php echo esc_url( $author_img ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="br-article-avatar" />
						<div>
							<p class="br-article-author-name"><?php echo esc_html( $author_name ); ?></p>
							<?php if ( '' !== $author_role ) : ?>
								<p class="br-article-author-role"><?php echo esc_html( $author_role ); ?></p>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( $show_share ) : ?>
						<div class="br-article-share">
							<button
								type="button"
								class="br-article-share-btn"
								data-br-copy-value="<?php echo esc_attr( $permalink ); ?>"
							>
								<?php esc_html_e( 'Copy link', 'beyondresad' ); ?>
							</button>
							<a
								href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="br-article-share-icon"
								aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'beyondresad' ); ?>"
							>
								<?php echo beyondresad_social_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<a
								href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $encoded_url . '&text=' . $encoded_title ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="br-article-share-icon"
								aria-label="<?php esc_attr_e( 'Share on X', 'beyondresad' ); ?>"
							>
								<?php echo beyondresad_social_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<a
								href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="br-article-share-icon"
								aria-label="<?php esc_attr_e( 'Share on Facebook', 'beyondresad' ); ?>"
							>
								<?php echo beyondresad_social_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>

	<div class="beyondresad-container br-article-media-wrap">
		<figure class="br-article-figure">
			<div class="br-article-cover">
				<img src="<?php echo esc_url( $cover_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="eager" />
			</div>
			<?php if ( ! empty( $cover_caption ) ) : ?>
				<figcaption class="br-article-caption"><?php echo esc_html( $cover_caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	</div>

	<div class="beyondresad-container br-article-layout <?php echo $show_toc ? 'has-rail' : 'no-rail'; ?>">
		<div class="br-article-main">
			<?php if ( $show_toc ) : ?>
				<details class="br-article-toc-mobile" data-br-toc-mobile hidden>
					<summary><?php esc_html_e( 'On this page', 'beyondresad' ); ?></summary>
					<nav class="br-article-toc-list" data-br-toc-list-mobile aria-label="<?php esc_attr_e( 'Table of contents', 'beyondresad' ); ?>"></nav>
				</details>
			<?php endif; ?>

			<div class="br-article-card">
				<div class="br-article-prose" data-br-article-content>
					<?php the_content(); ?>
				</div>

				<?php if ( is_array( $tags ) && ! empty( $tags ) ) : ?>
					<div class="br-article-tags">
						<strong><?php esc_html_e( 'Topics:', 'beyondresad' ); ?></strong>
						<?php foreach ( $tags as $t_idx => $tag_item ) : ?>
							<?php if ( $t_idx > 0 ) : ?>
								<span aria-hidden="true">&middot;</span>
							<?php endif; ?>
							<a href="<?php echo esc_url( get_tag_link( $tag_item->term_id ) ); ?>"><?php echo esc_html( $tag_item->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $show_author ) : ?>
				<div class="br-article-author-box">
					<img src="<?php echo esc_url( $author_img ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="br-article-author-box-img" />
					<div class="br-article-author-box-copy">
						<p class="br-blog-eyebrow"><?php esc_html_e( 'Written by', 'beyondresad' ); ?></p>
						<h3><?php echo esc_html( $author_name ); ?></h3>
						<?php if ( '' !== $author_role ) : ?>
							<p class="br-article-author-role"><?php echo esc_html( $author_role ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $author_bio ) : ?>
							<p class="br-article-author-bio"><?php echo esc_html( $author_bio ); ?></p>
						<?php endif; ?>
						<div class="br-article-author-links">
							<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html( sprintf( __( 'About %s', 'beyondresad' ), $author_name ) ); ?> &rarr;</a>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Direct Contact', 'beyondresad' ); ?> &rarr;</a>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $prev_post || $next_post ) : ?>
				<nav class="br-article-prevnext" aria-label="<?php esc_attr_e( 'Article navigation', 'beyondresad' ); ?>">
					<?php if ( $prev_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="br-prevnext-card">
							<span class="br-prevnext-label">&larr; <?php esc_html_e( 'Previous article', 'beyondresad' ); ?></span>
							<span class="br-prevnext-title"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
						</a>
					<?php else : ?>
						<div></div>
					<?php endif; ?>

					<?php if ( $next_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="br-prevnext-card is-next">
							<span class="br-prevnext-label"><?php esc_html_e( 'Next article', 'beyondresad' ); ?> &rarr;</span>
							<span class="br-prevnext-title"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
						</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>

			<?php
			if ( comments_open() || get_comments_number() ) :
				echo '<div class="br-article-comments">';
				comments_template();
				echo '</div>';
			endif;
			?>
		</div>

		<?php if ( $show_toc ) : ?>
			<aside class="br-article-rail">
				<div class="br-article-toc-card" data-br-toc-card hidden>
					<p class="br-article-toc-title"><?php esc_html_e( 'On This Page', 'beyondresad' ); ?></p>
					<nav class="br-article-toc-list" data-br-toc-list aria-label="<?php esc_attr_e( 'Table of contents', 'beyondresad' ); ?>"></nav>
				</div>

				<div class="br-article-help-card">
					<p class="br-blog-cta-eyebrow"><?php esc_html_e( 'Direct Consultation', 'beyondresad' ); ?></p>
					<h3><?php esc_html_e( 'Need help applying this strategy?', 'beyondresad' ); ?></h3>
					<p><?php esc_html_e( 'Skip the forms. Message directly on WhatsApp, email, or book a 20-minute video call.', 'beyondresad' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="beyondresad-btn beyondresad-btn-primary br-full-btn">
						<?php esc_html_e( 'Reach Out Directly', 'beyondresad' ); ?> &rarr;
					</a>
				</div>
			</aside>
		<?php endif; ?>
	</div>
</article>

<?php if ( $show_related && $related_q->have_posts() ) : ?>
	<section class="br-article-related-sec">
		<div class="beyondresad-container">
			<div class="br-blog-grid-head">
				<h2><?php esc_html_e( 'Continue Reading', 'beyondresad' ); ?></h2>
				<a href="<?php echo esc_url( $blog_url ); ?>" class="br-blog-reset-link"><?php esc_html_e( 'View all', 'beyondresad' ); ?> &rarr;</a>
			</div>

			<div class="br-blog-grid is-three-col">
				<?php
				$r_idx = 0;
				while ( $related_q->have_posts() ) :
					$related_q->the_post();
					$r_id    = get_the_ID();
					$r_cats  = get_the_category( $r_id );
					$r_cat   = ! empty( $r_cats ) ? $r_cats[0]->name : __( 'SEO', 'beyondresad' );
					$r_read  = beyondresad_estimate_read_time( get_post_field( 'post_content', $r_id ) );
					$r_thumb = has_post_thumbnail( $r_id )
						? (string) get_the_post_thumbnail_url( $r_id, 'large' )
						: $theme_img_base . $fallback_images[ $r_idx % count( $fallback_images ) ];
					$r_idx++;
					?>
					<article class="br-blog-card is-subtle">
						<a href="<?php the_permalink(); ?>" class="br-blog-card-link">
							<div class="br-blog-card-media">
								<img src="<?php echo esc_url( $r_thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							</div>
							<div class="br-blog-card-body">
								<div>
									<p class="br-blog-meta-line">
										<span class="br-blog-meta-accent"><?php echo esc_html( $r_cat ); ?></span>
										<span aria-hidden="true">&middot;</span>
										<span class="br-tabular"><?php echo esc_html( $r_read ); ?></span>
									</p>
									<h3 class="br-blog-card-title"><?php the_title(); ?></h3>
								</div>
								<div class="br-blog-card-foot">
									<span class="br-blog-read-more"><?php esc_html_e( 'Read article', 'beyondresad' ); ?> &rarr;</span>
								</div>
							</div>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;
