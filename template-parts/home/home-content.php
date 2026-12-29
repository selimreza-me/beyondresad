<?php
/**
 * Beyondresad Front Page / Home Page Template Part (v3.0.0)
 * Renders all 7 Dashboard-controlled sections:
 * 1. Hero (left copy + right animated portrait with SEO/AEO/GEO cards)
 * 2. Count / KPI Stats
 * 3. About Risad (animated photo + detailed bio + custom social links)
 * 4. Skills (dynamic progress grid)
 * 5. Work Process (numbered editorial steps)
 * 6. Client Reviews (configurable count limit)
 * 7. FAQ Accordion (zero-jQuery vanilla JS)
 *
 * @package Beyondresad
 * @since   3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$br_hero_enabled = ! empty( beyondresad_get_option( 'home_hero_enabled', true ) );
$br_hero_eyebrow = (string) beyondresad_get_option( 'home_hero_eyebrow', 'Technical SEO · AEO · GEO Consultant' );
$br_hero_heading = (string) beyondresad_get_option( 'home_hero_heading', 'Grow Qualified Organic Revenue Across Google & AI Search' );
$br_hero_desc    = (string) beyondresad_get_option( 'home_hero_description', '' );
$br_cta1_text    = (string) beyondresad_get_option( 'home_hero_primary_cta_text', 'Get a Free SEO Audit' );
$br_cta1_url     = beyondresad_safe_url( (string) beyondresad_get_option( 'home_hero_primary_cta_url', '#audit' ) );
$br_cta2_text    = (string) beyondresad_get_option( 'home_hero_secondary_cta_text', 'View Work Process' );
$br_cta2_url     = beyondresad_safe_url( (string) beyondresad_get_option( 'home_hero_secondary_cta_url', '#work-process' ) );

$br_hero_img_raw = trim( (string) beyondresad_get_option( 'home_hero_image_url', '' ) );
$br_hero_img     = ( '' !== $br_hero_img_raw ) ? beyondresad_safe_url( $br_hero_img_raw ) : '';
if ( '' === $br_hero_img || '#' === $br_hero_img ) {
	$br_hero_img = BEYONDRESAD_URI . 'assets/images/hero-risad.jpg';
}
$br_hero_alt = (string) beyondresad_get_option( 'home_hero_image_alt', 'Risad — Independent SEO, AEO & GEO Consultant' );

$br_b1_label = (string) beyondresad_get_option( 'home_hero_badge1_label', 'SEO' );
$br_b1_sub   = (string) beyondresad_get_option( 'home_hero_badge1_sub', 'Google Rankings' );
$br_b2_label = (string) beyondresad_get_option( 'home_hero_badge2_label', 'AEO' );
$br_b2_sub   = (string) beyondresad_get_option( 'home_hero_badge2_sub', 'Answer Engines' );
$br_b3_label = (string) beyondresad_get_option( 'home_hero_badge3_label', 'GEO' );
$br_b3_sub   = (string) beyondresad_get_option( 'home_hero_badge3_sub', 'AI Visibility' );

$br_stats_enabled = ! empty( beyondresad_get_option( 'home_stats_enabled', true ) );
$br_stats         = beyondresad_get_option( 'home_stats', array() );
if ( ! is_array( $br_stats ) ) {
	$br_stats = array();
}

$br_about_enabled = ! empty( beyondresad_get_option( 'home_about_enabled', true ) );
$br_about_eyebrow = (string) beyondresad_get_option( 'home_about_eyebrow', 'About Risad' );
$br_about_heading = (string) beyondresad_get_option( 'home_about_heading', 'Strategy-First Search Architect Built for Measurable Growth' );
$br_about_body    = (string) beyondresad_get_option( 'home_about_body', '' );
$br_about_caption = (string) beyondresad_get_option( 'home_about_image_caption', 'Audit · Architecture · Execution' );
$br_about_cta_t   = (string) beyondresad_get_option( 'home_about_cta_text', 'More About Me' );
$br_about_cta_u   = beyondresad_safe_url( (string) beyondresad_get_option( 'home_about_cta_url', '#contact' ) );
$br_about_img_raw = trim( (string) beyondresad_get_option( 'home_about_image_url', '' ) );
$br_about_img     = ( '' !== $br_about_img_raw ) ? beyondresad_safe_url( $br_about_img_raw ) : '';
if ( '' === $br_about_img || '#' === $br_about_img ) {
	$br_about_img = BEYONDRESAD_URI . 'assets/images/about-workspace.jpg';
}
$br_about_alt         = (string) beyondresad_get_option( 'home_about_image_alt', 'Risad technical SEO strategy workspace' );
$br_about_show_social = ! empty( beyondresad_get_option( 'home_about_show_social', true ) );
$br_about_socials_raw = beyondresad_get_option( 'home_about_social_links', array() );
$br_about_socials     = array();
if ( is_array( $br_about_socials_raw ) ) {
	$br_platforms = beyondresad_get_social_platforms();
	foreach ( $br_about_socials_raw as $srow ) {
		if ( ! is_array( $srow ) ) {
			continue;
		}
		$s_url = trim( (string) ( $srow['url'] ?? '' ) );
		if ( '' === $s_url ) {
			continue;
		}
		$s_plat = sanitize_key( (string) ( $srow['platform'] ?? 'globe' ) );
		if ( ! isset( $br_platforms[ $s_plat ] ) ) {
			$s_plat = 'globe';
		}
		$s_lbl              = trim( (string) ( $srow['label'] ?? '' ) );
		$br_about_socials[] = array(
			'platform' => $s_plat,
			'label'    => '' !== $s_lbl ? $s_lbl : $br_platforms[ $s_plat ],
			'url'      => $s_url,
		);
	}
}

$br_skills_enabled = ! empty( beyondresad_get_option( 'home_skills_enabled', true ) );
$br_skills_eyebrow = (string) beyondresad_get_option( 'home_skills_eyebrow', 'Core Expertise' );
$br_skills_heading = (string) beyondresad_get_option( 'home_skills_heading', 'Skills & Search Disciplines' );
$br_skills_sub     = (string) beyondresad_get_option( 'home_skills_subtitle', '' );
$br_skills         = beyondresad_get_option( 'home_skills', array() );
if ( ! is_array( $br_skills ) ) {
	$br_skills = array();
}

$br_process_enabled = ! empty( beyondresad_get_option( 'home_process_enabled', true ) );
$br_process_eyebrow = (string) beyondresad_get_option( 'home_process_eyebrow', 'Work Process' );
$br_process_heading = (string) beyondresad_get_option( 'home_process_heading', 'How Every Search Engagement Runs' );
$br_process_sub     = (string) beyondresad_get_option( 'home_process_subtitle', '' );
$br_process_steps   = beyondresad_get_option( 'home_process_steps', array() );
if ( ! is_array( $br_process_steps ) ) {
	$br_process_steps = array();
}

$br_reviews_enabled = ! empty( beyondresad_get_option( 'home_reviews_enabled', true ) );
$br_reviews_eyebrow = (string) beyondresad_get_option( 'home_reviews_eyebrow', 'Client Reviews' );
$br_reviews_heading = (string) beyondresad_get_option( 'home_reviews_heading', 'Trusted by Growth Teams & Founders' );
$br_reviews_sub     = (string) beyondresad_get_option( 'home_reviews_subtitle', '' );
$br_reviews_limit   = max( 1, min( 12, absint( beyondresad_get_option( 'home_reviews_limit', 3 ) ) ) );
$br_reviews_all     = beyondresad_get_option( 'home_reviews', array() );
if ( ! is_array( $br_reviews_all ) ) {
	$br_reviews_all = array();
}
$br_reviews_shown = array_slice( $br_reviews_all, 0, $br_reviews_limit );

$br_faq_enabled = ! empty( beyondresad_get_option( 'home_faq_enabled', true ) );
$br_faq_eyebrow = (string) beyondresad_get_option( 'home_faq_eyebrow', 'Frequently Asked Questions' );
$br_faq_heading = (string) beyondresad_get_option( 'home_faq_heading', 'Clear Answers Before We Start' );
$br_faq_sub     = (string) beyondresad_get_option( 'home_faq_subtitle', '' );
$br_faqs        = beyondresad_get_option( 'home_faqs', array() );
if ( ! is_array( $br_faqs ) ) {
	$br_faqs = array();
}
$br_global_cta_text = (string) beyondresad_get_option( 'header_cta_text', 'Book a Call' );
$br_global_cta_url  = beyondresad_safe_url( (string) beyondresad_get_option( 'header_cta_url', '#contact' ) );
?>
<div class="br-home">
	<?php if ( $br_hero_enabled ) : ?>
		<section id="home" class="br-home-hero">
			<div class="beyondresad-container br-home-hero-grid">
				<div class="br-home-hero-copy">
					<?php if ( '' !== trim( $br_hero_eyebrow ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $br_hero_eyebrow ); ?></p>
					<?php endif; ?>
					<h1 class="br-home-hero-title"><?php echo esc_html( $br_hero_heading ); ?></h1>
					<?php if ( '' !== trim( $br_hero_desc ) ) : ?>
						<p class="br-home-hero-desc"><?php echo esc_html( $br_hero_desc ); ?></p>
					<?php endif; ?>
					<div class="br-home-hero-actions">
						<?php if ( '' !== trim( $br_cta1_text ) ) : ?>
							<a class="beyondresad-btn-gradient" href="<?php echo esc_url( $br_cta1_url ); ?>">
								<span><?php echo esc_html( $br_cta1_text ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
							</a>
						<?php endif; ?>
						<?php if ( '' !== trim( $br_cta2_text ) ) : ?>
							<a class="beyondresad-btn-soft" href="<?php echo esc_url( $br_cta2_url ); ?>">
								<?php echo esc_html( $br_cta2_text ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<div class="br-home-hero-media">
					<div class="br-home-halo" aria-hidden="true"></div>
					<div class="br-home-orbit" aria-hidden="true"></div>
					<div class="br-home-portrait-frame">
						<img
							src="<?php echo esc_url( $br_hero_img ); ?>"
							alt="<?php echo esc_attr( $br_hero_alt ); ?>"
							class="br-home-portrait"
							loading="eager"
							decoding="async"
						/>
						<div class="br-home-portrait-scrim" aria-hidden="true"></div>
					</div>

					<?php if ( '' !== trim( $br_b1_label ) ) : ?>
						<div class="br-float-badge br-badge-seo">
							<span class="br-float-icon br-icon-grad" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
							</span>
							<span>
								<strong><?php echo esc_html( $br_b1_label ); ?></strong>
								<?php if ( '' !== trim( $br_b1_sub ) ) : ?>
									<small><?php echo esc_html( $br_b1_sub ); ?></small>
								<?php endif; ?>
							</span>
						</div>
					<?php endif; ?>

					<?php if ( '' !== trim( $br_b2_label ) ) : ?>
						<div class="br-float-badge br-badge-aeo">
							<span class="br-float-icon br-icon-navy" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg>
							</span>
							<span>
								<strong><?php echo esc_html( $br_b2_label ); ?></strong>
								<?php if ( '' !== trim( $br_b2_sub ) ) : ?>
									<small><?php echo esc_html( $br_b2_sub ); ?></small>
								<?php endif; ?>
							</span>
						</div>
					<?php endif; ?>

					<?php if ( '' !== trim( $br_b3_label ) ) : ?>
						<div class="br-float-badge br-badge-geo">
							<span class="br-float-icon br-icon-grad" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
							</span>
							<span>
								<strong><?php echo esc_html( $br_b3_label ); ?></strong>
								<?php if ( '' !== trim( $br_b3_sub ) ) : ?>
									<small><?php echo esc_html( $br_b3_sub ); ?></small>
								<?php endif; ?>
							</span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_stats_enabled && ! empty( $br_stats ) ) : ?>
		<section class="br-home-stats" aria-label="<?php esc_attr_e( 'Key milestones', 'beyondresad' ); ?>">
			<div class="beyondresad-container br-home-stats-grid cols-<?php echo (int) min( 4, max( 1, count( $br_stats ) ) ); ?>">
				<?php foreach ( $br_stats as $br_stat ) : ?>
					<?php
					$s_val = trim( (string) ( $br_stat['value'] ?? '' ) );
					$s_suf = trim( (string) ( $br_stat['suffix'] ?? '' ) );
					$s_lbl = trim( (string) ( $br_stat['label'] ?? '' ) );
					if ( '' === $s_val && '' === $s_lbl ) {
						continue;
					}
					?>
					<div class="br-home-stat">
						<p class="br-home-stat-num">
							<span><?php echo esc_html( $s_val ); ?></span><?php if ( '' !== $s_suf ) : ?><span class="br-home-stat-suf"><?php echo esc_html( $s_suf ); ?></span><?php endif; ?>
						</p>
						<p class="br-home-stat-label"><?php echo esc_html( $s_lbl ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_about_enabled ) : ?>
		<section id="about" class="br-home-section br-home-about">
			<div class="beyondresad-container br-home-about-grid">
				<div class="br-home-about-media">
					<div class="br-home-about-offset" aria-hidden="true"></div>
					<div class="br-home-about-frame">
						<img
							src="<?php echo esc_url( $br_about_img ); ?>"
							alt="<?php echo esc_attr( $br_about_alt ); ?>"
							loading="lazy"
							decoding="async"
						/>
						<?php if ( '' !== trim( $br_about_caption ) ) : ?>
							<div class="br-home-about-caption">
								<span><?php echo esc_html( $br_about_caption ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="br-home-about-copy">
					<?php if ( '' !== trim( $br_about_eyebrow ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $br_about_eyebrow ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( $br_about_heading ); ?></h2>
					<div class="br-home-about-body">
						<?php
						$br_paras = preg_split( '/\r?\n\s*\r?\n/', trim( $br_about_body ) );
						if ( is_array( $br_paras ) ) {
							foreach ( $br_paras as $br_para ) {
								$br_para = trim( (string) $br_para );
								if ( '' !== $br_para ) {
									echo '<p>' . esc_html( $br_para ) . '</p>';
								}
							}
						}
						?>
					</div>
					<?php if ( $br_about_show_social && ! empty( $br_about_socials ) ) : ?>
						<div class="br-home-about-social">
							<p class="br-home-social-title"><?php esc_html_e( 'Connect with Risad', 'beyondresad' ); ?></p>
							<div class="br-home-social-row">
								<?php foreach ( $br_about_socials as $asoc ) : ?>
									<a
										href="<?php echo esc_url( beyondresad_safe_url( $asoc['url'] ) ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										aria-label="<?php echo esc_attr( $asoc['label'] ); ?>"
										title="<?php echo esc_attr( $asoc['label'] ); ?>"
									>
										<?php echo beyondresad_social_icon( $asoc['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( '' !== trim( $br_about_cta_t ) ) : ?>
						<div class="br-home-about-cta">
							<a class="beyondresad-btn-gradient" href="<?php echo esc_url( $br_about_cta_u ); ?>">
								<span><?php echo esc_html( $br_about_cta_t ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_skills_enabled && ! empty( $br_skills ) ) : ?>
		<section id="skills" class="br-home-section br-home-surface">
			<div class="beyondresad-container">
				<div class="br-home-head">
					<?php if ( '' !== trim( $br_skills_eyebrow ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $br_skills_eyebrow ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( $br_skills_heading ); ?></h2>
					<?php if ( '' !== trim( $br_skills_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $br_skills_sub ); ?></p>
					<?php endif; ?>
				</div>

				<div class="br-home-skills-grid">
					<?php foreach ( $br_skills as $br_skill ) : ?>
						<?php
						$sk_name  = trim( (string) ( $br_skill['name'] ?? '' ) );
						$sk_level = max( 10, min( 100, absint( $br_skill['level'] ?? 85 ) ) );
						$sk_note  = trim( (string) ( $br_skill['note'] ?? '' ) );
						if ( '' === $sk_name ) {
							continue;
						}
						?>
						<div class="br-home-skill">
							<div class="br-home-skill-top">
								<h3><?php echo esc_html( $sk_name ); ?></h3>
								<span><?php echo (int) $sk_level; ?>%</span>
							</div>
							<div class="br-home-skill-track">
								<div class="br-home-skill-fill" style="width: <?php echo (int) $sk_level; ?>%;"></div>
							</div>
							<?php if ( '' !== $sk_note ) : ?>
								<p><?php echo esc_html( $sk_note ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_process_enabled && ! empty( $br_process_steps ) ) : ?>
		<section id="work-process" class="br-home-section">
			<div class="beyondresad-container">
				<div class="br-home-head">
					<?php if ( '' !== trim( $br_process_eyebrow ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $br_process_eyebrow ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( $br_process_heading ); ?></h2>
					<?php if ( '' !== trim( $br_process_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $br_process_sub ); ?></p>
					<?php endif; ?>
				</div>

				<div class="br-home-process-grid">
					<?php foreach ( $br_process_steps as $p_idx => $br_step ) : ?>
						<?php
						$p_num   = trim( (string) ( $br_step['step'] ?? '' ) );
						$p_num   = '' !== $p_num ? $p_num : str_pad( (string) ( $p_idx + 1 ), 2, '0', STR_PAD_LEFT );
						$p_title = trim( (string) ( $br_step['title'] ?? '' ) );
						$p_desc  = trim( (string) ( $br_step['description'] ?? '' ) );
						if ( '' === $p_title ) {
							continue;
						}
						?>
						<article class="br-home-step-card">
							<span class="br-home-step-num"><?php echo esc_html( $p_num ); ?></span>
							<h3><?php echo esc_html( $p_title ); ?></h3>
							<p><?php echo esc_html( $p_desc ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_reviews_enabled && ! empty( $br_reviews_shown ) ) : ?>
		<section id="reviews" class="br-home-section br-home-surface">
			<div class="beyondresad-container">
				<div class="br-home-head-row">
					<div class="br-home-head">
						<?php if ( '' !== trim( $br_reviews_eyebrow ) ) : ?>
							<p class="br-home-eyebrow"><?php echo esc_html( $br_reviews_eyebrow ); ?></p>
						<?php endif; ?>
						<h2 class="br-home-h2"><?php echo esc_html( $br_reviews_heading ); ?></h2>
						<?php if ( '' !== trim( $br_reviews_sub ) ) : ?>
							<p class="br-home-sub"><?php echo esc_html( $br_reviews_sub ); ?></p>
						<?php endif; ?>
					</div>
					<p class="br-home-review-count">
						<?php
						printf(
							esc_html__( 'Showing %1$d of %2$d reviews', 'beyondresad' ),
							(int) count( $br_reviews_shown ),
							(int) count( $br_reviews_all )
						);
						?>
					</p>
				</div>

				<div class="br-home-reviews-grid">
					<?php foreach ( $br_reviews_shown as $br_rv ) : ?>
						<?php
						$rv_name    = trim( (string) ( $br_rv['name'] ?? '' ) );
						$rv_role    = trim( (string) ( $br_rv['role'] ?? '' ) );
						$rv_company = trim( (string) ( $br_rv['company'] ?? '' ) );
						$rv_rating  = max( 1, min( 5, absint( $br_rv['rating'] ?? 5 ) ) );
						$rv_result  = trim( (string) ( $br_rv['result'] ?? '' ) );
						$rv_quote   = trim( (string) ( $br_rv['quote'] ?? '' ) );
						if ( '' === $rv_quote && '' === $rv_name ) {
							continue;
						}
						$rv_meta = implode( ' · ', array_filter( array( $rv_role, $rv_company ) ) );
						?>
						<article class="br-home-review-card">
							<div>
								<div class="br-home-review-top">
									<div class="br-home-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'beyondresad' ), $rv_rating ) ); ?>">
										<?php for ( $si = 1; $si <= 5; $si++ ) : ?>
											<svg class="<?php echo $si <= $rv_rating ? 'is-filled' : ''; ?>" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
										<?php endfor; ?>
									</div>
									<?php if ( '' !== $rv_result ) : ?>
										<span class="br-home-review-result"><?php echo esc_html( $rv_result ); ?></span>
									<?php endif; ?>
								</div>
								<p class="br-home-review-quote">&ldquo;<?php echo esc_html( $rv_quote ); ?>&rdquo;</p>
							</div>
							<div class="br-home-review-author">
								<strong><?php echo esc_html( $rv_name ); ?></strong>
								<?php if ( '' !== $rv_meta ) : ?>
									<span><?php echo esc_html( $rv_meta ); ?></span>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $br_faq_enabled && ! empty( $br_faqs ) ) : ?>
		<section id="faq" class="br-home-section">
			<div class="beyondresad-container br-home-faq-grid">
				<div class="br-home-faq-side">
					<?php if ( '' !== trim( $br_faq_eyebrow ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $br_faq_eyebrow ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( $br_faq_heading ); ?></h2>
					<?php if ( '' !== trim( $br_faq_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $br_faq_sub ); ?></p>
					<?php endif; ?>
					<a class="br-home-inline-link" href="<?php echo esc_url( $br_global_cta_url ); ?>">
						<span><?php echo esc_html( sprintf( __( 'Still have a question? %s', 'beyondresad' ), $br_global_cta_text ) ); ?></span>
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
					</a>
				</div>

				<div class="br-home-faq-list" data-br-faq-list>
					<?php foreach ( $br_faqs as $f_idx => $br_faq ) : ?>
						<?php
						$fq_q = trim( (string) ( $br_faq['question'] ?? '' ) );
						$fq_a = trim( (string) ( $br_faq['answer'] ?? '' ) );
						if ( '' === $fq_q ) {
							continue;
						}
						$is_open = ( 0 === $f_idx );
						?>
						<div class="br-home-faq-item<?php echo $is_open ? ' is-open' : ''; ?>" data-br-faq-item>
							<button type="button" class="br-home-faq-btn" data-br-faq-btn aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $fq_q ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
							</button>
							<div class="br-home-faq-panel"<?php echo $is_open ? '' : ' hidden'; ?>>
								<p><?php echo esc_html( $fq_a ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
