<?php
/**
 * Case Studies Page Listing & Deep-Dive View (?case=<slug>)
 *
 * @package Beyondresad
 * @since   3.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opt   = beyondresad_get_options();
$cases = is_array( $opt['case_studies'] ?? null ) && ! empty( $opt['case_studies'] )
	? array_values( $opt['case_studies'] )
	: beyondresad_get_default_case_studies();

$page_url   = get_permalink();
$req_slug   = isset( $_GET['case'] ) ? sanitize_title( wp_unslash( $_GET['case'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$active_ind = isset( $_GET['br_ind'] ) ? sanitize_text_field( wp_unslash( $_GET['br_ind'] ) ) : 'All'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( '' === $active_ind ) {
	$active_ind = 'All';
}

$grad_start = beyondresad_sanitize_hex( $opt['gradient_btn_start'] ?? '#02B3DF', '#02B3DF' );
$grad_mid   = beyondresad_sanitize_hex( $opt['color_bright'] ?? '#0183E5', '#0183E5' );
$grad_end   = beyondresad_sanitize_hex( $opt['gradient_btn_end'] ?? '#0076D6', '#0076D6' );
$accent     = $grad_mid;
$navy       = beyondresad_sanitize_hex( $opt['color_secondary'] ?? '#071A3D', '#071A3D' );

// Deep-dive view when ?case=<slug> matches a case study.
$detail_idx = -1;
if ( '' !== $req_slug ) {
	foreach ( $cases as $i => $cs_row ) {
		if ( ( $cs_row['slug'] ?? '' ) === $req_slug ) {
			$detail_idx = $i;
			break;
		}
	}
}

if ( $detail_idx >= 0 ) :
	$item      = $cases[ $detail_idx ];
	$prev_case = $detail_idx > 0 ? $cases[ $detail_idx - 1 ] : null;
	$next_case = $detail_idx < count( $cases ) - 1 ? $cases[ $detail_idx + 1 ] : null;
	$cover_url = beyondresad_resolve_case_cover( (string) ( $item['cover_image'] ?? 'case-saas-analytics' ) );
	$steps     = is_array( $item['steps'] ?? null ) ? $item['steps'] : array();
	$metrics   = is_array( $item['metrics'] ?? null ) ? $item['metrics'] : array();
	$c_labels  = is_array( $item['curve_labels'] ?? null ) ? $item['curve_labels'] : array();
	$c_values  = is_array( $item['curve_values'] ?? null ) ? $item['curve_values'] : array();
	$c_unit    = (string) ( $item['curve_unit'] ?? '' );
	$contact_u = beyondresad_safe_url( (string) ( $opt['cases_cta_primary_url'] ?? '#contact' ) );
	?>
	<div class="br-case-detail-page">
		<header class="br-case-detail-hero">
			<div class="br-container">
				<a class="br-case-back-link" href="<?php echo esc_url( $page_url ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
					<span><?php esc_html_e( 'Back to all case studies', 'beyondresad' ); ?></span>
				</a>

				<div class="br-case-detail-head">
					<div class="br-case-meta-line">
						<span class="is-accent"><?php echo esc_html( (string) ( $item['client'] ?? '' ) ); ?></span>
						<span aria-hidden="true">&middot;</span>
						<span><?php echo esc_html( (string) ( $item['industry'] ?? '' ) ); ?></span>
						<span aria-hidden="true">&middot;</span>
						<span><?php echo esc_html( (string) ( $item['service'] ?? '' ) ); ?></span>
						<span aria-hidden="true">&middot;</span>
						<span class="br-tabular"><?php echo esc_html( (string) ( $item['timeframe'] ?? '' ) ); ?></span>
					</div>

					<h1 class="br-case-detail-title"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></h1>
					<p class="br-case-detail-lead"><?php echo esc_html( (string) ( $item['summary'] ?? '' ) ); ?></p>
				</div>

				<dl class="br-case-scope-grid">
					<div>
						<dt><?php esc_html_e( 'Client', 'beyondresad' ); ?></dt>
						<dd><?php echo esc_html( (string) ( $item['client'] ?? '' ) ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Market', 'beyondresad' ); ?></dt>
						<dd><?php echo esc_html( (string) ( $item['market'] ?? ( $item['industry'] ?? '' ) ) ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Timeline', 'beyondresad' ); ?></dt>
						<dd class="br-tabular"><?php echo esc_html( (string) ( $item['timeframe'] ?? '' ) ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Primary Focus', 'beyondresad' ); ?></dt>
						<dd><?php echo esc_html( (string) ( $item['service'] ?? '' ) ); ?></dd>
					</div>
				</dl>
			</div>
		</header>

		<div class="br-container br-case-cover-wrap">
			<div class="br-case-cover-box">
				<img src="<?php echo esc_url( $cover_url ); ?>" alt="<?php echo esc_attr( (string) ( $item['title'] ?? '' ) ); ?>" loading="eager" decoding="async" />
			</div>
		</div>

		<div class="br-container br-case-detail-body">
			<div class="br-case-detail-grid">
				<div class="br-case-main-col">
					<div class="br-case-panel">
						<div class="br-case-narrative-block">
							<p class="br-case-section-kicker"><?php esc_html_e( '01. The Challenge', 'beyondresad' ); ?></p>
							<h2><?php esc_html_e( 'What was holding growth back', 'beyondresad' ); ?></h2>
							<p><?php echo esc_html( (string) ( $item['challenge'] ?? '' ) ); ?></p>
						</div>
						<div class="br-case-narrative-block is-divider">
							<p class="br-case-section-kicker"><?php esc_html_e( '02. Strategic Approach', 'beyondresad' ); ?></p>
							<h2><?php esc_html_e( 'How we prioritized impact', 'beyondresad' ); ?></h2>
							<p><?php echo esc_html( (string) ( $item['strategy'] ?? '' ) ); ?></p>
						</div>
					</div>

					<?php if ( ! empty( $steps ) ) : ?>
						<div class="br-case-panel">
							<p class="br-case-section-kicker"><?php esc_html_e( '03. Execution Plan', 'beyondresad' ); ?></p>
							<h2><?php esc_html_e( 'Key actions delivered', 'beyondresad' ); ?></h2>
							<div class="br-case-steps-list">
								<?php foreach ( $steps as $s_idx => $step ) : ?>
									<div class="br-case-step-row">
										<span class="br-case-step-num br-tabular"><?php echo esc_html( str_pad( (string) ( $s_idx + 1 ), 2, '0', STR_PAD_LEFT ) . '.' ); ?></span>
										<div>
											<h3><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></h3>
											<p><?php echo esc_html( (string) ( $step['detail'] ?? '' ) ); ?></p>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $metrics ) ) : ?>
						<div class="br-case-panel br-case-table-panel">
							<div class="br-case-table-head">
								<p class="br-case-section-kicker"><?php esc_html_e( '04. Verified Outcomes', 'beyondresad' ); ?></p>
								<h2>
									<?php
									/* translators: %s: case study timeframe */
									echo esc_html( sprintf( __( 'Before vs. After (%s)', 'beyondresad' ), (string) ( $item['timeframe'] ?? '' ) ) );
									?>
								</h2>
							</div>
							<div class="br-case-table-scroll">
								<table class="br-case-metrics-table">
									<thead>
										<tr>
											<th><?php esc_html_e( 'Metric', 'beyondresad' ); ?></th>
											<th class="is-right"><?php esc_html_e( 'Before', 'beyondresad' ); ?></th>
											<th class="is-right"><?php esc_html_e( 'After', 'beyondresad' ); ?></th>
											<th class="is-right"><?php esc_html_e( 'Change', 'beyondresad' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $metrics as $mrow ) : ?>
											<tr>
												<td class="is-label"><?php echo esc_html( (string) ( $mrow['label'] ?? '' ) ); ?></td>
												<td class="is-right is-muted br-tabular"><?php echo esc_html( (string) ( $mrow['before'] ?? '' ) ); ?></td>
												<td class="is-right is-strong br-tabular"><?php echo esc_html( (string) ( $mrow['after'] ?? '' ) ); ?></td>
												<td class="is-right is-accent br-tabular"><?php echo esc_html( (string) ( $mrow['change'] ?? '' ) ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					<?php endif; ?>

					<?php
					if ( count( $c_values ) >= 2 ) {
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- generated internally with escaped values.
						echo beyondresad_render_growth_svg( $c_labels, $c_values, $c_unit, $accent, $navy );
					}
					?>

					<?php if ( ! empty( $item['quote'] ) ) : ?>
						<blockquote class="br-case-quote-card">
							<p>&ldquo;<?php echo esc_html( (string) $item['quote'] ); ?>&rdquo;</p>
							<footer>
								<strong><?php echo esc_html( (string) ( $item['quote_author'] ?? '' ) ); ?></strong>
								<?php if ( ! empty( $item['quote_role'] ) ) : ?>
									<span> &middot; <?php echo esc_html( (string) $item['quote_role'] ); ?></span>
								<?php endif; ?>
							</footer>
						</blockquote>
					<?php endif; ?>

					<?php if ( $prev_case || $next_case ) : ?>
						<nav class="br-case-prevnext" aria-label="<?php esc_attr_e( 'Case study navigation', 'beyondresad' ); ?>">
							<?php if ( $prev_case ) : ?>
								<a class="br-case-nav-card" href="<?php echo esc_url( add_query_arg( 'case', (string) $prev_case['slug'], $page_url ) ); ?>">
									<span class="br-case-nav-label">&larr; <?php esc_html_e( 'Previous case study', 'beyondresad' ); ?></span>
									<span class="br-case-nav-title"><?php echo esc_html( (string) $prev_case['title'] ); ?></span>
								</a>
							<?php else : ?>
								<span></span>
							<?php endif; ?>

							<?php if ( $next_case ) : ?>
								<a class="br-case-nav-card is-next" href="<?php echo esc_url( add_query_arg( 'case', (string) $next_case['slug'], $page_url ) ); ?>">
									<span class="br-case-nav-label"><?php esc_html_e( 'Next case study', 'beyondresad' ); ?> &rarr;</span>
									<span class="br-case-nav-title"><?php echo esc_html( (string) $next_case['title'] ); ?></span>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>

				<aside class="br-case-rail">
					<div class="br-case-snapshot-card">
						<p class="br-case-rail-kicker"><?php esc_html_e( 'Outcome Snapshot', 'beyondresad' ); ?></p>
						<div class="br-case-snap-primary">
							<p class="br-case-snap-value is-accent br-tabular"><?php echo esc_html( (string) ( $item['headline_stat'] ?? '' ) ); ?></p>
							<p class="br-case-snap-label"><?php echo esc_html( (string) ( $item['headline_label'] ?? '' ) ); ?></p>
						</div>
						<div class="br-case-snap-secondary">
							<p class="br-case-snap-value br-tabular"><?php echo esc_html( (string) ( $item['secondary_stat'] ?? '' ) ); ?></p>
							<p class="br-case-snap-label"><?php echo esc_html( (string) ( $item['secondary_label'] ?? '' ) ); ?></p>
						</div>
						<p class="br-case-snap-meta br-tabular">
							<?php
							/* translators: 1: timeframe, 2: market */
							echo esc_html( sprintf( __( 'Measured over %1$s · %2$s', 'beyondresad' ), (string) ( $item['timeframe'] ?? '' ), (string) ( $item['market'] ?? '' ) ) );
							?>
						</p>
					</div>

					<div class="br-case-help-card">
						<p class="br-case-help-kicker"><?php esc_html_e( 'Work Together', 'beyondresad' ); ?></p>
						<h3><?php esc_html_e( 'Want a similar breakdown for your site?', 'beyondresad' ); ?></h3>
						<p><?php esc_html_e( 'Reach out directly on WhatsApp, email, or book a 20-minute video call — no forms required.', 'beyondresad' ); ?></p>
						<a class="br-btn-gradient br-case-help-btn" href="<?php echo esc_url( $contact_u ); ?>">
							<span><?php esc_html_e( 'Start a Direct Chat', 'beyondresad' ); ?></span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
						</a>
					</div>
				</aside>
			</div>
		</div>
	</div>
	<?php
	return;
endif;

// Listing view.
$industries = array( 'All' );
foreach ( $cases as $cs_row ) {
	$ind = trim( (string) ( $cs_row['industry'] ?? '' ) );
	if ( '' !== $ind && ! in_array( $ind, $industries, true ) ) {
		$industries[] = $ind;
	}
}
if ( ! in_array( $active_ind, $industries, true ) ) {
	$active_ind = 'All';
}

$filtered = array();
foreach ( $cases as $cs_row ) {
	if ( 'All' === $active_ind || trim( (string) ( $cs_row['industry'] ?? '' ) ) === $active_ind ) {
		$filtered[] = $cs_row;
	}
}

$featured_case = null;
if ( ! empty( $opt['cases_show_featured'] ) && 'All' === $active_ind && ! empty( $filtered ) ) {
	foreach ( $filtered as $cs_row ) {
		if ( ! empty( $cs_row['featured'] ) ) {
			$featured_case = $cs_row;
			break;
		}
	}
	if ( ! $featured_case ) {
		$featured_case = $filtered[0];
	}
}

$grid_cases = array();
foreach ( $filtered as $cs_row ) {
	if ( $featured_case && ( $cs_row['slug'] ?? '' ) === ( $featured_case['slug'] ?? '' ) ) {
		continue;
	}
	$grid_cases[] = $cs_row;
}

$summary_stats = is_array( $opt['cases_summary_stats'] ?? null ) ? $opt['cases_summary_stats'] : array();
?>
<div class="br-cases-page">
	<?php if ( ! empty( $opt['cases_hero_enabled'] ) ) : ?>
		<section class="br-cases-hero">
			<div class="br-container">
				<div class="br-cases-hero-head">
					<?php if ( ! empty( $opt['cases_hero_eyebrow'] ) ) : ?>
						<p class="br-cases-eyebrow"><?php echo esc_html( (string) $opt['cases_hero_eyebrow'] ); ?></p>
					<?php endif; ?>
					<h1 class="br-cases-title"><?php echo esc_html( (string) ( $opt['cases_hero_heading'] ?? '' ) ); ?></h1>
					<?php if ( ! empty( $opt['cases_hero_lead'] ) ) : ?>
						<p class="br-cases-lead"><?php echo esc_html( (string) $opt['cases_hero_lead'] ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $opt['cases_show_summary_strip'] ) && ! empty( $summary_stats ) ) : ?>
					<div class="br-cases-stats-strip">
						<?php foreach ( $summary_stats as $st ) : ?>
							<div class="br-cases-stat-item">
								<p class="br-cases-stat-value br-tabular">
									<?php echo esc_html( (string) ( $st['value'] ?? '' ) ); ?><span><?php echo esc_html( (string) ( $st['suffix'] ?? '' ) ); ?></span>
								</p>
								<p class="br-cases-stat-label"><?php echo esc_html( (string) ( $st['label'] ?? '' ) ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $opt['cases_show_filter'] ) && count( $industries ) > 2 ) : ?>
					<div class="br-cases-filter-bar">
						<div class="br-cases-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter case studies by industry', 'beyondresad' ); ?>">
							<?php foreach ( $industries as $ind ) : ?>
								<?php
								$is_active = ( $active_ind === $ind );
								$tab_url   = ( 'All' === $ind ) ? remove_query_arg( 'br_ind', $page_url ) : add_query_arg( 'br_ind', $ind, $page_url );
								?>
								<a
									role="tab"
									aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
									href="<?php echo esc_url( $tab_url ); ?>"
									class="br-cases-tab<?php echo $is_active ? ' is-active' : ''; ?>"
								><?php echo esc_html( $ind ); ?></a>
							<?php endforeach; ?>
						</div>
						<span class="br-cases-count br-tabular">
							<?php
							$cnt = count( $filtered );
							/* translators: %d: number of case studies */
							echo esc_html( sprintf( _n( '%d case study', '%d case studies', $cnt, 'beyondresad' ), $cnt ) );
							?>
						</span>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $featured_case ) : ?>
		<?php
		$f_url   = add_query_arg( 'case', (string) $featured_case['slug'], $page_url );
		$f_cover = beyondresad_resolve_case_cover( (string) ( $featured_case['cover_image'] ?? 'case-saas-analytics' ) );
		?>
		<section class="br-container br-cases-featured-sec">
			<a class="br-cases-featured-card" href="<?php echo esc_url( $f_url ); ?>">
				<div class="br-cases-featured-media">
					<img src="<?php echo esc_url( $f_cover ); ?>" alt="<?php echo esc_attr( (string) ( $featured_case['title'] ?? '' ) ); ?>" loading="eager" decoding="async" />
				</div>
				<div class="br-cases-featured-body">
					<div>
						<div class="br-case-meta-line">
							<span class="is-accent"><?php echo esc_html( (string) ( $opt['cases_featured_label'] ?? 'Featured Case Study' ) ); ?></span>
							<span aria-hidden="true">&middot;</span>
							<span><?php echo esc_html( (string) ( $featured_case['industry'] ?? '' ) ); ?></span>
							<span aria-hidden="true">&middot;</span>
							<span class="br-tabular"><?php echo esc_html( (string) ( $featured_case['timeframe'] ?? '' ) ); ?></span>
						</div>
						<h2 class="br-cases-featured-title"><?php echo esc_html( (string) ( $featured_case['title'] ?? '' ) ); ?></h2>
						<p class="br-cases-featured-summary"><?php echo esc_html( (string) ( $featured_case['summary'] ?? '' ) ); ?></p>

						<div class="br-cases-metric-pair">
							<div>
								<p class="br-cases-metric-val is-accent br-tabular"><?php echo esc_html( (string) ( $featured_case['headline_stat'] ?? '' ) ); ?></p>
								<p class="br-cases-metric-lbl"><?php echo esc_html( (string) ( $featured_case['headline_label'] ?? '' ) ); ?></p>
							</div>
							<div>
								<p class="br-cases-metric-val br-tabular"><?php echo esc_html( (string) ( $featured_case['secondary_stat'] ?? '' ) ); ?></p>
								<p class="br-cases-metric-lbl"><?php echo esc_html( (string) ( $featured_case['secondary_label'] ?? '' ) ); ?></p>
							</div>
						</div>
					</div>

					<div class="br-cases-card-foot">
						<span class="br-cases-client-line">
							<strong><?php echo esc_html( (string) ( $featured_case['client'] ?? '' ) ); ?></strong>
							<span> &middot; <?php echo esc_html( (string) ( $featured_case['service'] ?? '' ) ); ?></span>
						</span>
						<span class="br-cases-read-cta">
							<?php esc_html_e( 'Read Case Study', 'beyondresad' ); ?> &rarr;
						</span>
					</div>
				</div>
			</a>
		</section>
	<?php endif; ?>

	<section class="br-container br-cases-grid-sec">
		<?php if ( $featured_case && ! empty( $grid_cases ) ) : ?>
			<div class="br-cases-grid-head">
				<h2><?php esc_html_e( 'More Client Results', 'beyondresad' ); ?></h2>
				<span class="br-tabular">
					<?php
					$gcnt = count( $grid_cases );
					/* translators: %d: number of projects */
					echo esc_html( sprintf( _n( '%d documented project', '%d documented projects', $gcnt, 'beyondresad' ), $gcnt ) );
					?>
				</span>
			</div>
		<?php endif; ?>

		<div class="br-cases-grid">
			<?php foreach ( $grid_cases as $cs ) : ?>
				<?php
				$c_url   = add_query_arg( 'case', (string) $cs['slug'], $page_url );
				$c_cover = beyondresad_resolve_case_cover( (string) ( $cs['cover_image'] ?? 'case-saas-analytics' ) );
				?>
				<a class="br-cases-card" href="<?php echo esc_url( $c_url ); ?>">
					<div class="br-cases-card-media">
						<img src="<?php echo esc_url( $c_cover ); ?>" alt="<?php echo esc_attr( (string) ( $cs['title'] ?? '' ) ); ?>" loading="lazy" decoding="async" />
					</div>
					<div class="br-cases-card-body">
						<div>
							<div class="br-case-meta-line">
								<span class="is-accent"><?php echo esc_html( (string) ( $cs['industry'] ?? '' ) ); ?></span>
								<span aria-hidden="true">&middot;</span>
								<span><?php echo esc_html( (string) ( $cs['service'] ?? '' ) ); ?></span>
								<span aria-hidden="true">&middot;</span>
								<span class="br-tabular"><?php echo esc_html( (string) ( $cs['timeframe'] ?? '' ) ); ?></span>
							</div>
							<h3 class="br-cases-card-title"><?php echo esc_html( (string) ( $cs['title'] ?? '' ) ); ?></h3>
							<p class="br-cases-card-summary"><?php echo esc_html( (string) ( $cs['summary'] ?? '' ) ); ?></p>
						</div>

						<div class="br-cases-card-bottom">
							<div class="br-cases-metric-pair is-compact">
								<div>
									<p class="br-cases-metric-val is-accent br-tabular"><?php echo esc_html( (string) ( $cs['headline_stat'] ?? '' ) ); ?></p>
									<p class="br-cases-metric-lbl"><?php echo esc_html( (string) ( $cs['headline_label'] ?? '' ) ); ?></p>
								</div>
								<div>
									<p class="br-cases-metric-val br-tabular"><?php echo esc_html( (string) ( $cs['secondary_stat'] ?? '' ) ); ?></p>
									<p class="br-cases-metric-lbl"><?php echo esc_html( (string) ( $cs['secondary_label'] ?? '' ) ); ?></p>
								</div>
							</div>
							<div class="br-cases-card-foot">
								<strong class="br-cases-client-name"><?php echo esc_html( (string) ( $cs['client'] ?? '' ) ); ?></strong>
								<span class="br-cases-read-cta"><?php esc_html_e( 'View Breakdown', 'beyondresad' ); ?> &rarr;</span>
							</div>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( ! empty( $opt['cases_cta_enabled'] ) ) : ?>
		<section class="br-container br-cases-cta-sec">
			<div class="br-cases-cta-box">
				<div class="br-cases-cta-inner">
					<?php if ( ! empty( $opt['cases_cta_eyebrow'] ) ) : ?>
						<p class="br-cases-cta-eyebrow"><?php echo esc_html( (string) $opt['cases_cta_eyebrow'] ); ?></p>
					<?php endif; ?>
					<h2><?php echo esc_html( (string) ( $opt['cases_cta_heading'] ?? '' ) ); ?></h2>
					<?php if ( ! empty( $opt['cases_cta_description'] ) ) : ?>
						<p class="br-cases-cta-desc"><?php echo esc_html( (string) $opt['cases_cta_description'] ); ?></p>
					<?php endif; ?>
					<div class="br-cases-cta-actions">
						<?php if ( ! empty( $opt['cases_cta_primary_text'] ) ) : ?>
							<a class="br-btn-gradient br-cases-cta-primary" href="<?php echo esc_url( beyondresad_safe_url( (string) ( $opt['cases_cta_primary_url'] ?? '#contact' ) ) ); ?>">
								<span><?php echo esc_html( (string) $opt['cases_cta_primary_text'] ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $opt['cases_cta_secondary_text'] ) ) : ?>
							<a class="br-cases-cta-secondary" href="<?php echo esc_url( beyondresad_safe_url( (string) ( $opt['cases_cta_secondary_url'] ?? '#blog' ) ) ); ?>">
								<?php echo esc_html( (string) $opt['cases_cta_secondary_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
