<?php
/**
 * Client Reviews Page Content Template (v3.5.0)
 * Hero + Dynamic Rating Breakdown + 4-Col Proof Strip, Featured Client Story,
 * Service Filter / Search / Sort, 2-Column Reviews Grid, Verified Platforms,
 * and Bottom Consultation Banner.
 *
 * @package Beyondresad
 * @since   3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opt     = beyondresad_get_options();
$reviews = is_array( $opt['client_reviews'] ?? null ) && ! empty( $opt['client_reviews'] )
	? array_values( $opt['client_reviews'] )
	: beyondresad_get_default_client_reviews();

$platforms = is_array( $opt['reviews_platforms'] ?? null ) && ! empty( $opt['reviews_platforms'] )
	? array_values( $opt['reviews_platforms'] )
	: beyondresad_get_default_review_platforms();

$stats = is_array( $opt['reviews_stats'] ?? null ) && ! empty( $opt['reviews_stats'] )
	? array_values( $opt['reviews_stats'] )
	: array();

// Resolve Case Studies page URL for cross-linking reviews to deep-dive case studies.
$cases_page_url = '';
$cases_pages    = get_pages(
	array(
		'meta_key'   => '_wp_page_template',
		'meta_value' => 'templates/template-case-studies.php',
		'number'     => 1,
	)
);
if ( ! empty( $cases_pages ) && isset( $cases_pages[0]->ID ) ) {
	$cases_page_url = (string) get_permalink( $cases_pages[0]->ID );
}

// Compute live rating distribution from reviews array.
$rating_counts = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
foreach ( $reviews as $row ) {
	$star_key = min( 5, max( 1, (int) round( (float) ( $row['rating'] ?? 5 ) ) ) );
	$rating_counts[ $star_key ]++;
}
$total_reviews = max( 1, count( $reviews ) );

// Unique services for filter bar.
$services = array( 'All' );
foreach ( $reviews as $row ) {
	$svc = trim( (string) ( $row['service'] ?? '' ) );
	if ( '' !== $svc && ! in_array( $svc, $services, true ) ) {
		$services[] = $svc;
	}
}

$active_svc = isset( $_GET['br_svc'] ) ? sanitize_text_field( wp_unslash( $_GET['br_svc'] ) ) : 'All'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( '' === $active_svc || ! in_array( $active_svc, $services, true ) ) {
	$active_svc = 'All';
}

// Determine featured review (shown when viewing All).
$show_featured   = ! empty( $opt['reviews_show_featured'] ) && 'All' === $active_svc && ! empty( $reviews );
$featured_review = null;
if ( $show_featured ) {
	foreach ( $reviews as $row ) {
		if ( ! empty( $row['featured'] ) ) {
			$featured_review = $row;
			break;
		}
	}
	if ( null === $featured_review ) {
		$featured_review = $reviews[0];
	}
}

// Small helper closures for monogram initials and solid star SVG markup.
$br_initials = static function ( string $name ): string {
	$cleaned = trim( (string) preg_replace( '/^(Dr|Mr|Ms|Mrs)\.?\s+/i', '', $name ) );
	$parts   = preg_split( '/\s+/', $cleaned ) ?: array();
	$parts   = array_values( array_filter( $parts ) );
	if ( empty( $parts ) ) {
		return 'C';
	}
	if ( 1 === count( $parts ) ) {
		return strtoupper( function_exists( 'mb_substr' ) ? mb_substr( $parts[0], 0, 2 ) : substr( $parts[0], 0, 2 ) );
	}
	$first = function_exists( 'mb_substr' ) ? mb_substr( $parts[0], 0, 1 ) : substr( $parts[0], 0, 1 );
	$last  = function_exists( 'mb_substr' ) ? mb_substr( $parts[ count( $parts ) - 1 ], 0, 1 ) : substr( $parts[ count( $parts ) - 1 ], 0, 1 );
	return strtoupper( $first . $last );
};

$br_render_stars = static function ( float $rating, string $size = 'sm' ): string {
	$clamped = min( 5, max( 1, (int) round( $rating ) ) );
	$px      = 'md' === $size ? 16 : 14;
	$label   = sprintf( /* translators: %d: star count */ __( '%d out of 5 stars', 'beyondresad' ), $clamped );
	$html    = '<span class="br-review-stars" aria-label="' . esc_attr( $label ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$fill = $i <= $clamped ? '#F59E0B' : '#E2E8F0';
		$html .= '<svg width="' . $px . '" height="' . $px . '" viewBox="0 0 24 24" fill="' . $fill . '" stroke="' . $fill . '" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
	}
	$html .= '</span>';
	return $html;
};

$overall_score = trim( (string) ( $opt['reviews_overall_score'] ?? '4.9' ) );
if ( '' === $overall_score ) {
	$overall_score = '4.9';
}
$overall_float = (float) $overall_score;
if ( $overall_float <= 0 ) {
	$overall_float = 5.0;
}

$page_url = get_permalink();
$feat_id  = $featured_review ? (string) ( $featured_review['id'] ?? '' ) : '';
?>
<div class="br-reviews-page" data-br-reviews-page>
	<?php if ( ! empty( $opt['reviews_hero_enabled'] ) ) : ?>
		<section class="br-reviews-hero">
			<div class="br-container">
				<div class="br-reviews-hero-grid<?php echo empty( $opt['reviews_show_summary_card'] ) ? ' is-single' : ''; ?>">
					<div class="br-reviews-hero-copy">
						<?php if ( ! empty( $opt['reviews_hero_eyebrow'] ) ) : ?>
							<p class="br-reviews-kicker"><?php echo esc_html( (string) $opt['reviews_hero_eyebrow'] ); ?></p>
						<?php endif; ?>
						<h1 class="br-reviews-title"><?php echo esc_html( (string) ( $opt['reviews_hero_heading'] ?? '' ) ); ?></h1>
						<?php if ( ! empty( $opt['reviews_hero_lead'] ) ) : ?>
							<p class="br-reviews-lead"><?php echo esc_html( (string) $opt['reviews_hero_lead'] ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $opt['reviews_show_summary_card'] ) ) : ?>
						<aside class="br-reviews-summary-card" aria-label="<?php esc_attr_e( 'Overall rating breakdown', 'beyondresad' ); ?>">
							<div class="br-reviews-summary-top">
								<div>
									<p class="br-reviews-summary-label"><?php esc_html_e( 'Overall Satisfaction', 'beyondresad' ); ?></p>
									<div class="br-reviews-score-row">
										<span class="br-reviews-score br-tabular"><?php echo esc_html( $overall_score ); ?></span>
										<span class="br-reviews-score-max br-tabular">/ 5.0</span>
									</div>
								</div>
								<div class="br-reviews-summary-meta">
									<?php
									// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped internally.
									echo $br_render_stars( $overall_float, 'md' );
									?>
									<p class="br-reviews-count-label"><?php echo esc_html( (string) ( $opt['reviews_count_label'] ?? '' ) ); ?></p>
								</div>
							</div>

							<div class="br-reviews-bars">
								<?php foreach ( array( 5, 4, 3, 2, 1 ) as $star ) : ?>
									<?php
									$cnt = (int) ( $rating_counts[ $star ] ?? 0 );
									$pct = (int) round( ( $cnt / $total_reviews ) * 100 );
									?>
									<div class="br-reviews-bar-row">
										<span class="br-reviews-bar-label br-tabular">
											<?php
											/* translators: %d: star number */
											echo esc_html( sprintf( _n( '%d star', '%d stars', $star, 'beyondresad' ), $star ) );
											?>
										</span>
										<div class="br-reviews-bar-track">
											<div class="br-reviews-bar-fill<?php echo $pct > 0 ? ' is-filled' : ''; ?>" style="width:<?php echo esc_attr( (string) $pct ); ?>%"></div>
										</div>
										<span class="br-reviews-bar-count br-tabular"><?php echo esc_html( (string) $cnt ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						</aside>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $opt['reviews_show_stats_strip'] ) && ! empty( $stats ) ) : ?>
					<div class="br-reviews-stats-strip">
						<?php foreach ( $stats as $st ) : ?>
							<div class="br-reviews-stat-item">
								<p class="br-reviews-stat-value br-tabular">
									<?php echo esc_html( (string) ( $st['value'] ?? '' ) ); ?><span><?php echo esc_html( (string) ( $st['suffix'] ?? '' ) ); ?></span>
								</p>
								<p class="br-reviews-stat-label"><?php echo esc_html( (string) ( $st['label'] ?? '' ) ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $featured_review ) : ?>
		<?php
		$f_rating   = (float) ( $featured_review['rating'] ?? 5 );
		$f_name     = (string) ( $featured_review['name'] ?? '' );
		$f_role_co  = implode( ', ', array_filter( array( (string) ( $featured_review['role'] ?? '' ), (string) ( $featured_review['company'] ?? '' ) ) ) );
		$f_slug     = sanitize_title( (string) ( $featured_review['case_study_slug'] ?? '' ) );
		$f_case_url = ( '' !== $f_slug && '' !== $cases_page_url ) ? add_query_arg( 'case', $f_slug, $cases_page_url ) : '';
		?>
		<section class="br-container br-reviews-featured-wrap" data-br-reviews-featured>
			<article class="br-reviews-featured-card">
				<div class="br-reviews-featured-top">
					<div class="br-review-meta-line">
						<span class="is-accent"><?php echo esc_html( (string) ( $opt['reviews_featured_label'] ?? 'Featured Client Story' ) ); ?></span>
						<?php if ( ! empty( $featured_review['service'] ) ) : ?>
							<span aria-hidden="true">&middot;</span>
							<span><?php echo esc_html( (string) $featured_review['service'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $featured_review['platform'] ) ) : ?>
							<span aria-hidden="true">&middot;</span>
							<span><?php echo esc_html( (string) $featured_review['platform'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $featured_review['date'] ) ) : ?>
							<span aria-hidden="true">&middot;</span>
							<span class="br-tabular"><?php echo esc_html( (string) $featured_review['date'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped internally.
					echo $br_render_stars( $f_rating, 'md' );
					?>
				</div>

				<blockquote class="br-reviews-featured-quote">&ldquo;<?php echo esc_html( (string) ( $featured_review['quote'] ?? '' ) ); ?>&rdquo;</blockquote>

				<?php if ( ! empty( $featured_review['result_headline'] ) ) : ?>
					<p class="br-reviews-featured-outcome">
						<?php
						/* translators: %s: documented result headline */
						echo esc_html( sprintf( __( 'Documented outcome: %s', 'beyondresad' ), (string) $featured_review['result_headline'] ) );
						?>
					</p>
				<?php endif; ?>

				<div class="br-reviews-featured-foot">
					<div class="br-review-author">
						<span class="br-review-avatar is-lg" aria-hidden="true"><?php echo esc_html( $br_initials( $f_name ) ); ?></span>
						<div>
							<p class="br-review-name is-lg"><?php echo esc_html( $f_name ); ?></p>
							<?php if ( '' !== $f_role_co ) : ?>
								<p class="br-review-role"><?php echo esc_html( $f_role_co ); ?></p>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( '' !== $f_case_url ) : ?>
						<a class="br-review-case-link is-lg" href="<?php echo esc_url( $f_case_url ); ?>">
							<span><?php esc_html_e( 'Read Full Case Study', 'beyondresad' ); ?></span>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
						</a>
					<?php endif; ?>
				</div>
			</article>
		</section>
	<?php endif; ?>

	<section class="br-container br-reviews-main">
		<?php if ( ! empty( $opt['reviews_show_filter'] ) ) : ?>
			<div class="br-reviews-toolbar">
				<nav class="br-reviews-tabs" aria-label="<?php esc_attr_e( 'Filter client reviews by service', 'beyondresad' ); ?>">
					<?php foreach ( $services as $svc ) : ?>
						<?php
						$is_active = ( $svc === $active_svc );
						$tab_url   = 'All' === $svc ? $page_url : add_query_arg( 'br_svc', $svc, $page_url );
						?>
						<a
							href="<?php echo esc_url( $tab_url ); ?>"
							class="br-reviews-tab<?php echo $is_active ? ' is-active' : ''; ?>"
							data-br-review-tab="<?php echo esc_attr( $svc ); ?>"
							aria-current="<?php echo $is_active ? 'true' : 'false'; ?>"
						><?php echo esc_html( $svc ); ?></a>
					<?php endforeach; ?>
				</nav>

				<div class="br-reviews-controls">
					<div class="br-reviews-search-wrap">
						<svg class="br-reviews-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
						<input
							type="search"
							class="br-reviews-search"
							data-br-review-search
							placeholder="<?php esc_attr_e( 'Search reviews...', 'beyondresad' ); ?>"
							aria-label="<?php esc_attr_e( 'Search client reviews', 'beyondresad' ); ?>"
						/>
					</div>

					<select class="br-reviews-sort" data-br-review-sort aria-label="<?php esc_attr_e( 'Sort reviews', 'beyondresad' ); ?>">
						<option value="recent"><?php esc_html_e( 'Sort: Most Recent', 'beyondresad' ); ?></option>
						<option value="rating"><?php esc_html_e( 'Sort: Highest Rated', 'beyondresad' ); ?></option>
					</select>
				</div>
			</div>
		<?php endif; ?>

		<div class="br-reviews-grid" data-br-reviews-grid>
			<?php foreach ( $reviews as $idx => $rev ) : ?>
				<?php
				$r_id       = (string) ( $rev['id'] ?? ( 'rev-' . $idx ) );
				$r_service  = trim( (string) ( $rev['service'] ?? '' ) );
				$r_platform = trim( (string) ( $rev['platform'] ?? '' ) );
				$r_date     = trim( (string) ( $rev['date'] ?? '' ) );
				$r_rating   = (float) ( $rev['rating'] ?? 5 );
				$r_name     = (string) ( $rev['name'] ?? '' );
				$r_role_co  = implode( ', ', array_filter( array( (string) ( $rev['role'] ?? '' ), (string) ( $rev['company'] ?? '' ) ) ) );
				$r_result   = (string) ( $rev['result_headline'] ?? '' );
				$r_quote    = (string) ( $rev['quote'] ?? '' );
				$r_slug     = sanitize_title( (string) ( $rev['case_study_slug'] ?? '' ) );
				$r_case_url = ( '' !== $r_slug && '' !== $cases_page_url ) ? add_query_arg( 'case', $r_slug, $cases_page_url ) : '';
				$is_feat_dup = ( '' !== $feat_id && $r_id === $feat_id );
				$hidden_svc  = ( 'All' !== $active_svc && $r_service !== $active_svc );
				$search_hay  = strtolower( implode( ' ', array( $r_name, $r_role_co, $r_quote, $r_result, $r_platform, $r_service ) ) );
				?>
				<article
					class="br-review-card"
					data-br-review-card
					data-service="<?php echo esc_attr( $r_service ); ?>"
					data-rating="<?php echo esc_attr( number_format( $r_rating, 1, '.', '' ) ); ?>"
					data-order="<?php echo esc_attr( (string) $idx ); ?>"
					data-featured="<?php echo $is_feat_dup ? '1' : '0'; ?>"
					data-search="<?php echo esc_attr( $search_hay ); ?>"
					<?php echo ( $is_feat_dup || $hidden_svc ) ? 'hidden' : ''; ?>
				>
					<div>
						<div class="br-review-card-top">
							<div class="br-review-rating-pair">
								<?php
								// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped internally.
								echo $br_render_stars( $r_rating, 'sm' );
								?>
								<span class="br-review-rating-num br-tabular"><?php echo esc_html( number_format( $r_rating, 1 ) ); ?></span>
							</div>
							<span class="br-review-platform-meta">
								<?php
								echo esc_html( $r_platform . ( '' !== $r_date ? ' · ' . $r_date : '' ) );
								?>
							</span>
						</div>

						<?php if ( '' !== $r_result ) : ?>
							<p class="br-review-result"><?php echo esc_html( $r_result ); ?></p>
						<?php endif; ?>

						<blockquote class="br-review-quote">&ldquo;<?php echo esc_html( $r_quote ); ?>&rdquo;</blockquote>
					</div>

					<div class="br-review-card-foot">
						<div class="br-review-author">
							<span class="br-review-avatar" aria-hidden="true"><?php echo esc_html( $br_initials( $r_name ) ); ?></span>
							<div class="br-review-author-text">
								<p class="br-review-name"><?php echo esc_html( $r_name ); ?></p>
								<?php if ( '' !== $r_role_co ) : ?>
									<p class="br-review-role"><?php echo esc_html( $r_role_co ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( '' !== $r_case_url ) : ?>
							<a class="br-review-case-link" href="<?php echo esc_url( $r_case_url ); ?>">
								<span><?php esc_html_e( 'Case Study', 'beyondresad' ); ?></span>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
							</a>
						<?php elseif ( '' !== $r_service ) : ?>
							<span class="br-review-service-label"><?php echo esc_html( $r_service ); ?></span>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="br-reviews-empty" data-br-reviews-empty hidden>
			<p class="br-reviews-empty-title"><?php esc_html_e( 'No reviews matched your filter', 'beyondresad' ); ?></p>
			<p class="br-reviews-empty-sub"><?php esc_html_e( 'Try clearing your search or selecting another service category.', 'beyondresad' ); ?></p>
			<button type="button" class="br-btn-gradient br-reviews-reset-btn" data-br-reviews-reset><?php esc_html_e( 'Reset Filters', 'beyondresad' ); ?></button>
		</div>
	</section>

	<?php if ( ! empty( $opt['reviews_show_platforms'] ) && ! empty( $platforms ) ) : ?>
		<section class="br-reviews-platforms-section">
			<div class="br-container">
				<h2 class="br-reviews-platforms-heading"><?php echo esc_html( (string) ( $opt['reviews_platforms_heading'] ?? 'Where Clients Leave Verified Feedback' ) ); ?></h2>
				<div class="br-reviews-platforms-grid">
					<?php foreach ( $platforms as $plat ) : ?>
						<?php $plat_url = beyondresad_safe_url( (string) ( $plat['url'] ?? '#contact' ) ); ?>
						<a class="br-reviews-platform-item" href="<?php echo esc_url( $plat_url ); ?>">
							<div class="br-reviews-platform-top">
								<span class="br-reviews-platform-name"><?php echo esc_html( (string) ( $plat['name'] ?? '' ) ); ?></span>
								<span class="br-reviews-platform-score br-tabular"><?php echo esc_html( (string) ( $plat['rating'] ?? '' ) ); ?></span>
							</div>
							<div class="br-reviews-platform-bot">
								<span class="br-tabular"><?php echo esc_html( (string) ( $plat['count_label'] ?? '' ) ); ?></span>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $opt['reviews_cta_enabled'] ) ) : ?>
		<section class="br-container br-reviews-cta-wrap">
			<div class="br-reviews-cta-box">
				<div class="br-reviews-cta-inner">
					<?php if ( ! empty( $opt['reviews_cta_eyebrow'] ) ) : ?>
						<p class="br-reviews-cta-kicker"><?php echo esc_html( (string) $opt['reviews_cta_eyebrow'] ); ?></p>
					<?php endif; ?>
					<h2 class="br-reviews-cta-heading"><?php echo esc_html( (string) ( $opt['reviews_cta_heading'] ?? '' ) ); ?></h2>
					<?php if ( ! empty( $opt['reviews_cta_description'] ) ) : ?>
						<p class="br-reviews-cta-desc"><?php echo esc_html( (string) $opt['reviews_cta_description'] ); ?></p>
					<?php endif; ?>
					<div class="br-reviews-cta-actions">
						<?php if ( ! empty( $opt['reviews_cta_primary_text'] ) ) : ?>
							<a class="br-btn-gradient br-reviews-cta-primary" href="<?php echo esc_url( beyondresad_safe_url( (string) ( $opt['reviews_cta_primary_url'] ?? '#contact' ) ) ); ?>">
								<span><?php echo esc_html( (string) $opt['reviews_cta_primary_text'] ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $opt['reviews_cta_secondary_text'] ) ) : ?>
							<a class="br-reviews-cta-secondary" href="<?php echo esc_url( beyondresad_safe_url( (string) ( $opt['reviews_cta_secondary_url'] ?? '#case-studies' ) ) ); ?>">
								<span><?php echo esc_html( (string) $opt['reviews_cta_secondary_text'] ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
