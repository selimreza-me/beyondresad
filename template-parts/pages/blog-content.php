<?php
/**
 * Blog Archive & Editorial Listing Template Part (v3.3.0)
 *
 * Uses native WordPress posts (WP_Query) with live category filtering,
 * search, featured lead article, balanced 2/3 column grid, and pagination.
 *
 * @package Beyondresad
 * @since   3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts = beyondresad_get_options();

$hero_on      = ! empty( $opts['blog_hero_enabled'] );
$hero_eyebrow = trim( (string) ( $opts['blog_hero_eyebrow'] ?? 'Journal & Field Notes' ) );
$hero_heading = trim( (string) ( $opts['blog_hero_heading'] ?? 'SEO, AEO & GEO Insights Built from Real Work' ) );
$hero_lead    = trim( (string) ( $opts['blog_hero_lead'] ?? '' ) );
$show_search  = ! empty( $opts['blog_show_search'] );
$show_cats    = ! empty( $opts['blog_show_category_filter'] );
$show_feat    = ! empty( $opts['blog_show_featured'] );
$feat_label   = trim( (string) ( $opts['blog_featured_eyebrow'] ?? 'Featured Essay' ) );
$cols         = ( isset( $opts['blog_posts_per_row'] ) && 2 === (int) $opts['blog_posts_per_row'] ) ? 2 : 3;

$cta_on        = ! empty( $opts['blog_cta_enabled'] );
$cta_eyebrow   = trim( (string) ( $opts['blog_cta_eyebrow'] ?? '' ) );
$cta_heading   = trim( (string) ( $opts['blog_cta_heading'] ?? '' ) );
$cta_desc      = trim( (string) ( $opts['blog_cta_description'] ?? '' ) );
$cta_pri_text  = trim( (string) ( $opts['blog_cta_primary_text'] ?? '' ) );
$cta_pri_url   = beyondresad_safe_url( (string) ( $opts['blog_cta_primary_url'] ?? '#contact' ) );
$cta_sec_text  = trim( (string) ( $opts['blog_cta_secondary_text'] ?? '' ) );
$cta_sec_url   = beyondresad_safe_url( (string) ( $opts['blog_cta_secondary_url'] ?? '#about' ) );

$base_blog_url = beyondresad_get_blog_page_url();

// Active filters (category archive OR query parameter).
$active_cat_slug = '';
if ( is_category() ) {
	$queried = get_queried_object();
	if ( $queried instanceof WP_Term ) {
		$active_cat_slug = $queried->slug;
	}
} elseif ( isset( $_GET['br_cat'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active_cat_slug = sanitize_title( wp_unslash( $_GET['br_cat'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

$search_term = '';
if ( isset( $_GET['br_s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$search_term = sanitize_text_field( wp_unslash( $_GET['br_s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
} elseif ( is_search() ) {
	$search_term = get_search_query();
}

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$is_filtering = ( '' !== $active_cat_slug || '' !== $search_term || is_tag() );

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 9,
	'paged'               => $paged,
	'ignore_sticky_posts' => false,
);

if ( '' !== $active_cat_slug ) {
	$query_args['category_name'] = $active_cat_slug;
}
if ( is_tag() ) {
	$tag_obj = get_queried_object();
	if ( $tag_obj instanceof WP_Term ) {
		$query_args['tag'] = $tag_obj->slug;
	}
}
if ( '' !== $search_term ) {
	$query_args['s'] = $search_term;
}

$blog_query = new WP_Query( $query_args );
$posts_list = $blog_query->posts;
$total_found = (int) $blog_query->found_posts;

$featured_post = null;
$grid_posts    = $posts_list;

if ( $show_feat && ! $is_filtering && 1 === $paged && ! empty( $posts_list ) ) {
	$featured_post = array_shift( $grid_posts );
}

$categories = get_categories(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'number'     => 10,
	)
);

$fallback_images = array(
	'blog-featured-aeo.jpg',
	'blog-technical-seo.jpg',
	'blog-ecommerce-seo.jpg',
	'blog-local-seo.jpg',
	'about-workspace.jpg',
	'about-editorial.jpg',
);
$theme_img_base = get_template_directory_uri() . '/assets/images/';

$get_card_thumb = static function ( $post_obj, $index ) use ( $fallback_images, $theme_img_base ) {
	if ( has_post_thumbnail( $post_obj ) ) {
		$src = get_the_post_thumbnail_url( $post_obj, 'large' );
		if ( $src ) {
			return $src;
		}
	}
	$file = $fallback_images[ $index % count( $fallback_images ) ];
	return $theme_img_base . $file;
};
?>

<div class="br-blog-page">
	<?php if ( $hero_on ) : ?>
		<section class="br-blog-hero">
			<div class="beyondresad-container">
				<div class="br-blog-hero-copy">
					<?php if ( '' !== $hero_eyebrow ) : ?>
						<p class="br-blog-eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
					<?php endif; ?>
					<h1 class="br-blog-title"><?php echo esc_html( $hero_heading ); ?></h1>
					<?php if ( '' !== $hero_lead ) : ?>
						<p class="br-blog-lead"><?php echo esc_html( $hero_lead ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $show_cats || $show_search ) : ?>
					<div class="br-blog-utility">
						<?php if ( $show_cats ) : ?>
							<nav class="br-blog-cats" aria-label="<?php esc_attr_e( 'Filter articles by category', 'beyondresad' ); ?>">
								<a
									href="<?php echo esc_url( $base_blog_url ); ?>"
									class="br-blog-cat-btn <?php echo '' === $active_cat_slug ? 'is-active' : ''; ?>"
								>
									<?php esc_html_e( 'All Articles', 'beyondresad' ); ?>
								</a>
								<?php foreach ( $categories as $cat ) : ?>
									<?php
									$cat_url = add_query_arg( 'br_cat', $cat->slug, $base_blog_url );
									?>
									<a
										href="<?php echo esc_url( $cat_url ); ?>"
										class="br-blog-cat-btn <?php echo $active_cat_slug === $cat->slug ? 'is-active' : ''; ?>"
									>
										<?php echo esc_html( $cat->name ); ?>
									</a>
								<?php endforeach; ?>
							</nav>
						<?php endif; ?>

						<?php if ( $show_search ) : ?>
							<div class="br-blog-search-wrap">
								<form role="search" method="get" action="<?php echo esc_url( $base_blog_url ); ?>" class="br-blog-search-form">
									<?php if ( '' !== $active_cat_slug ) : ?>
										<input type="hidden" name="br_cat" value="<?php echo esc_attr( $active_cat_slug ); ?>" />
									<?php endif; ?>
									<label for="br-blog-search-input" class="screen-reader-text"><?php esc_html_e( 'Search articles', 'beyondresad' ); ?></label>
									<svg class="br-blog-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<circle cx="11" cy="11" r="8"></circle>
										<path d="m21 21-4.3-4.3"></path>
									</svg>
									<input
										id="br-blog-search-input"
										type="search"
										name="br_s"
										value="<?php echo esc_attr( $search_term ); ?>"
										placeholder="<?php esc_attr_e( 'Search articles...', 'beyondresad' ); ?>"
										class="br-blog-search-input"
									/>
								</form>
								<span class="br-blog-count">
									<?php
									echo esc_html(
										sprintf(
											/* translators: %d: total number of articles */
											_n( '%d article', '%d articles', $total_found, 'beyondresad' ),
											$total_found
										)
									);
									?>
								</span>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $featured_post instanceof WP_Post ) : ?>
		<?php
		$f_id      = $featured_post->ID;
		$f_url     = get_permalink( $f_id );
		$f_cats    = get_the_category( $f_id );
		$f_cat     = ! empty( $f_cats ) ? $f_cats[0]->name : __( 'Insights', 'beyondresad' );
		$f_read    = beyondresad_estimate_read_time( $featured_post->post_content );
		$f_excerpt = has_excerpt( $f_id ) ? get_the_excerpt( $f_id ) : wp_trim_words( wp_strip_all_tags( $featured_post->post_content ), 32, '…' );
		$f_author  = get_the_author_meta( 'display_name', (int) $featured_post->post_author );
		$f_date    = get_the_date( 'M j, Y', $f_id );
		$f_thumb   = $get_card_thumb( $featured_post, 0 );
		?>
		<section class="br-blog-featured-sec">
			<div class="beyondresad-container">
				<a href="<?php echo esc_url( $f_url ); ?>" class="br-blog-featured-card">
					<div class="br-blog-featured-media">
						<img src="<?php echo esc_url( $f_thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $f_id ) ); ?>" loading="eager" />
					</div>
					<div class="br-blog-featured-body">
						<div>
							<p class="br-blog-meta-line">
								<span class="br-blog-meta-accent"><?php echo esc_html( $feat_label ); ?></span>
								<span aria-hidden="true">&middot;</span>
								<span><?php echo esc_html( $f_cat ); ?></span>
								<span aria-hidden="true">&middot;</span>
								<span class="br-tabular"><?php echo esc_html( $f_read ); ?></span>
							</p>
							<h2 class="br-blog-featured-title"><?php echo esc_html( get_the_title( $f_id ) ); ?></h2>
							<p class="br-blog-featured-excerpt"><?php echo esc_html( $f_excerpt ); ?></p>
						</div>
						<div class="br-blog-featured-foot">
							<span class="br-blog-author-date br-tabular">
								<strong><?php echo esc_html( $f_author ); ?></strong>
								<span aria-hidden="true">&middot;</span>
								<?php echo esc_html( $f_date ); ?>
							</span>
							<span class="br-blog-read-more">
								<?php esc_html_e( 'Read Article', 'beyondresad' ); ?> &rarr;
							</span>
						</div>
					</div>
				</a>
			</div>
		</section>
	<?php endif; ?>

	<section class="br-blog-grid-sec">
		<div class="beyondresad-container">
			<?php if ( $featured_post && ! empty( $grid_posts ) ) : ?>
				<div class="br-blog-grid-head">
					<h2><?php esc_html_e( 'Latest Articles', 'beyondresad' ); ?></h2>
					<span class="br-tabular">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %d: article count */
								_n( '%d more guide', '%d more guides', count( $grid_posts ), 'beyondresad' ),
								count( $grid_posts )
							)
						);
						?>
					</span>
				</div>
			<?php elseif ( $is_filtering && ! empty( $grid_posts ) ) : ?>
				<div class="br-blog-grid-head">
					<h2>
						<?php
						if ( '' !== $search_term ) {
							echo esc_html( sprintf( __( 'Search results for “%s”', 'beyondresad' ), $search_term ) );
						} elseif ( '' !== $active_cat_slug ) {
							$cat_term = get_category_by_slug( $active_cat_slug );
							echo esc_html( $cat_term ? $cat_term->name : $active_cat_slug );
						} else {
							echo esc_html( single_term_title( '', false ) );
						}
						?>
					</h2>
					<a href="<?php echo esc_url( $base_blog_url ); ?>" class="br-blog-reset-link"><?php esc_html_e( 'Reset filters', 'beyondresad' ); ?></a>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $grid_posts ) ) : ?>
				<div class="br-blog-grid <?php echo 2 === $cols ? 'is-two-col' : 'is-three-col'; ?>">
					<?php foreach ( $grid_posts as $idx => $post_obj ) : ?>
						<?php
						$p_id      = $post_obj->ID;
						$p_url     = get_permalink( $p_id );
						$p_cats    = get_the_category( $p_id );
						$p_cat     = ! empty( $p_cats ) ? $p_cats[0]->name : __( 'SEO', 'beyondresad' );
						$p_read    = beyondresad_estimate_read_time( $post_obj->post_content );
						$p_excerpt = has_excerpt( $p_id ) ? get_the_excerpt( $p_id ) : wp_trim_words( wp_strip_all_tags( $post_obj->post_content ), 24, '…' );
						$p_date    = get_the_date( 'M j, Y', $p_id );
						$p_thumb   = $get_card_thumb( $post_obj, $idx + 1 );
						?>
						<article id="post-<?php echo esc_attr( (string) $p_id ); ?>" class="br-blog-card">
							<a href="<?php echo esc_url( $p_url ); ?>" class="br-blog-card-link">
								<div class="br-blog-card-media">
									<img src="<?php echo esc_url( $p_thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $p_id ) ); ?>" loading="lazy" />
								</div>
								<div class="br-blog-card-body">
									<div>
										<p class="br-blog-meta-line">
											<span class="br-blog-meta-accent"><?php echo esc_html( $p_cat ); ?></span>
											<span aria-hidden="true">&middot;</span>
											<span class="br-tabular"><?php echo esc_html( $p_read ); ?></span>
										</p>
										<h3 class="br-blog-card-title"><?php echo esc_html( get_the_title( $p_id ) ); ?></h3>
										<p class="br-blog-card-excerpt"><?php echo esc_html( $p_excerpt ); ?></p>
									</div>
									<div class="br-blog-card-foot">
										<span class="br-tabular"><?php echo esc_html( $p_date ); ?></span>
										<span class="br-blog-read-more"><?php esc_html_e( 'Read', 'beyondresad' ); ?> &rarr;</span>
									</div>
								</div>
							</a>
						</article>
					<?php endforeach; ?>
				</div>

				<?php
				$total_pages = (int) $blog_query->max_num_pages;
				if ( $total_pages > 1 ) :
					?>
					<nav class="br-blog-pagination" aria-label="<?php esc_attr_e( 'Blog pagination', 'beyondresad' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'total'     => $total_pages,
									'current'   => $paged,
									'prev_text' => '&larr; ' . __( 'Previous', 'beyondresad' ),
									'next_text' => __( 'Next', 'beyondresad' ) . ' &rarr;',
									'type'      => 'list',
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>

			<?php elseif ( ! $featured_post ) : ?>
				<div class="br-blog-empty">
					<h2><?php esc_html_e( 'No articles found yet', 'beyondresad' ); ?></h2>
					<p>
						<?php
						if ( $is_filtering ) {
							esc_html_e( 'Try a different search term or reset the active category filter.', 'beyondresad' );
						} else {
							esc_html_e( 'Publish your first article from WordPress Posts → Add New and it will appear here automatically.', 'beyondresad' );
						}
						?>
					</p>
					<?php if ( $is_filtering ) : ?>
						<a href="<?php echo esc_url( $base_blog_url ); ?>" class="beyondresad-btn beyondresad-btn-primary">
							<?php esc_html_e( 'Show All Articles', 'beyondresad' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $cta_on && '' !== $cta_heading ) : ?>
		<section class="br-blog-cta-sec">
			<div class="beyondresad-container">
				<div class="br-blog-cta-box">
					<div class="br-blog-cta-inner">
						<?php if ( '' !== $cta_eyebrow ) : ?>
							<p class="br-blog-cta-eyebrow"><?php echo esc_html( $cta_eyebrow ); ?></p>
						<?php endif; ?>
						<h2 class="br-blog-cta-title"><?php echo esc_html( $cta_heading ); ?></h2>
						<?php if ( '' !== $cta_desc ) : ?>
							<p class="br-blog-cta-desc"><?php echo esc_html( $cta_desc ); ?></p>
						<?php endif; ?>
						<div class="br-blog-cta-actions">
							<?php if ( '' !== $cta_pri_text ) : ?>
								<a href="<?php echo esc_url( $cta_pri_url ); ?>" class="beyondresad-btn beyondresad-btn-primary">
									<?php echo esc_html( $cta_pri_text ); ?> &rarr;
								</a>
							<?php endif; ?>
							<?php if ( '' !== $cta_sec_text ) : ?>
								<a href="<?php echo esc_url( $cta_sec_url ); ?>" class="br-blog-cta-ghost">
									<?php echo esc_html( $cta_sec_text ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
wp_reset_postdata();
