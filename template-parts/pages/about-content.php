<?php
/**
 * About Page Template Part — 7 Editable Sections.
 *
 * @package Beyondresad
 * @since   3.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_img_raw  = trim( (string) beyondresad_get_option( 'about_hero_image_url', '' ) );
$hero_img_url  = '' !== $hero_img_raw ? beyondresad_safe_url( $hero_img_raw ) : BEYONDRESAD_URI . 'assets/images/about-editorial.jpg';
$story_img_raw = trim( (string) beyondresad_get_option( 'about_story_image_url', '' ) );
$story_img_url = '' !== $story_img_raw ? beyondresad_safe_url( $story_img_raw ) : BEYONDRESAD_URI . 'assets/images/about-workspace.jpg';

$facts = array();
for ( $fi = 1; $fi <= 4; $fi++ ) {
	$fl = trim( (string) beyondresad_get_option( "about_fact{$fi}_label", '' ) );
	$fv = trim( (string) beyondresad_get_option( "about_fact{$fi}_value", '' ) );
	if ( '' !== $fl || '' !== $fv ) {
		$facts[] = array( 'label' => $fl, 'value' => $fv );
	}
}

$story_body = (string) beyondresad_get_option( 'about_story_body', '' );
$story_ps   = array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n\s*\r?\n/', $story_body ) ?: array() ) ) );

$about_stats    = beyondresad_get_option( 'about_stats', array() );
$about_stats    = is_array( $about_stats ) ? $about_stats : array();
$about_values   = beyondresad_get_option( 'about_values', array() );
$about_values   = is_array( $about_values ) ? $about_values : array();
$about_timeline = beyondresad_get_option( 'about_timeline', array() );
$about_timeline = is_array( $about_timeline ) ? $about_timeline : array();
$about_tools    = beyondresad_get_option( 'about_tools', array() );
$about_tools    = is_array( $about_tools ) ? $about_tools : array();
$about_socials  = beyondresad_get_option( 'about_social_links', array() );
$about_socials  = is_array( $about_socials ) ? $about_socials : array();
$stat_cols      = count( $about_stats ) <= 2 ? 'cols-2' : ( count( $about_stats ) === 3 ? 'cols-3' : 'cols-4' );
$platforms      = beyondresad_get_social_platforms();
?>

<div class="br-about-page">
	<?php if ( beyondresad_get_option( 'about_hero_enabled', true ) ) : ?>
		<section class="br-about-hero">
			<div class="br-container">
				<div class="br-about-hero-grid">
					<div class="br-about-hero-copy">
						<?php $eyebrow = (string) beyondresad_get_option( 'about_hero_eyebrow', '' ); ?>
						<?php if ( '' !== trim( $eyebrow ) ) : ?>
							<p class="br-home-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
						<?php endif; ?>
						<h1 class="br-about-title"><?php echo esc_html( (string) beyondresad_get_option( 'about_hero_heading', '' ) ); ?></h1>
						<p class="br-about-lead"><?php echo esc_html( (string) beyondresad_get_option( 'about_hero_lead', '' ) ); ?></p>
						<div class="br-home-hero-actions">
							<?php $p_txt = (string) beyondresad_get_option( 'about_hero_primary_cta_text', '' ); ?>
							<?php if ( '' !== trim( $p_txt ) ) : ?>
								<a class="beyondresad-gradient-btn br-home-btn-primary" href="<?php echo esc_url( beyondresad_safe_url( (string) beyondresad_get_option( 'about_hero_primary_cta_url', '#contact' ) ) ); ?>">
									<span><?php echo esc_html( $p_txt ); ?></span>
									<?php echo beyondresad_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php $s_txt = (string) beyondresad_get_option( 'about_hero_secondary_cta_text', '' ); ?>
							<?php if ( '' !== trim( $s_txt ) ) : ?>
								<a class="br-home-btn-secondary" href="<?php echo esc_url( beyondresad_safe_url( (string) beyondresad_get_option( 'about_hero_secondary_cta_url', '#audit' ) ) ); ?>">
									<?php echo esc_html( $s_txt ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<div class="br-about-hero-media">
						<div class="br-about-photo-offset" aria-hidden="true"></div>
						<figure class="br-about-figure">
							<div class="br-about-photo-box">
								<img
									src="<?php echo esc_url( $hero_img_url ); ?>"
									alt="<?php echo esc_attr( (string) beyondresad_get_option( 'about_hero_image_alt', 'Risad — Beyondresad' ) ); ?>"
									loading="eager"
									decoding="async"
								/>
							</div>
							<?php $h_cap = (string) beyondresad_get_option( 'about_hero_image_caption', '' ); ?>
							<?php if ( '' !== trim( $h_cap ) ) : ?>
								<figcaption class="br-about-figcaption">
									<span><?php echo esc_html( $h_cap ); ?></span>
									<span class="br-about-brand-tag"><?php echo esc_html( (string) beyondresad_get_option( 'site_title', 'Beyondresad' ) ); ?></span>
								</figcaption>
							<?php endif; ?>
						</figure>
					</div>
				</div>

				<?php if ( ! empty( $facts ) ) : ?>
					<div class="br-about-facts">
						<?php foreach ( $facts as $fact ) : ?>
							<div class="br-about-fact">
								<span><?php echo esc_html( $fact['label'] ); ?></span>
								<strong><?php echo esc_html( $fact['value'] ); ?></strong>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_story_enabled', true ) ) : ?>
		<section class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-about-story-grid">
					<div class="br-about-story-media">
						<figure class="br-about-figure">
							<div class="br-about-photo-box">
								<img
									src="<?php echo esc_url( $story_img_url ); ?>"
									alt="<?php echo esc_attr( (string) beyondresad_get_option( 'about_story_image_alt', 'Workspace' ) ); ?>"
									loading="lazy"
									decoding="async"
								/>
							</div>
							<?php $st_cap = (string) beyondresad_get_option( 'about_story_image_caption', '' ); ?>
							<?php if ( '' !== trim( $st_cap ) ) : ?>
								<figcaption class="br-about-figcaption">
									<span><?php echo esc_html( $st_cap ); ?></span>
								</figcaption>
							<?php endif; ?>
						</figure>
					</div>

					<div class="br-about-story-copy">
						<?php $st_ey = (string) beyondresad_get_option( 'about_story_eyebrow', '' ); ?>
						<?php if ( '' !== trim( $st_ey ) ) : ?>
							<p class="br-home-eyebrow"><?php echo esc_html( $st_ey ); ?></p>
						<?php endif; ?>
						<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'about_story_heading', '' ) ); ?></h2>
						<div class="br-about-prose">
							<?php foreach ( $story_ps as $p_text ) : ?>
								<p><?php echo esc_html( $p_text ); ?></p>
							<?php endforeach; ?>
						</div>
						<?php $quote = trim( (string) beyondresad_get_option( 'about_story_quote', '' ) ); ?>
						<?php if ( '' !== $quote ) : ?>
							<figure class="br-about-quote">
								<blockquote>&ldquo;<?php echo esc_html( $quote ); ?>&rdquo;</blockquote>
								<?php $q_auth = trim( (string) beyondresad_get_option( 'about_story_quote_author', '' ) ); ?>
								<?php if ( '' !== $q_auth ) : ?>
									<figcaption>&mdash; <?php echo esc_html( $q_auth ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_stats_enabled', true ) && ! empty( $about_stats ) ) : ?>
		<section class="br-home-section br-home-surface-bg">
			<div class="br-container">
				<div class="br-home-head">
					<?php $a_st_ey = (string) beyondresad_get_option( 'about_stats_eyebrow', '' ); ?>
					<?php if ( '' !== trim( $a_st_ey ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $a_st_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'about_stats_heading', '' ) ); ?></h2>
				</div>
				<div class="br-home-stats-grid <?php echo esc_attr( $stat_cols ); ?>">
					<?php foreach ( $about_stats as $st ) : ?>
						<div class="br-about-stat-card">
							<strong class="br-home-stat-val"><?php echo esc_html( (string) ( $st['value'] ?? '' ) . (string) ( $st['suffix'] ?? '' ) ); ?></strong>
							<span><?php echo esc_html( (string) ( $st['label'] ?? '' ) ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_values_enabled', true ) && ! empty( $about_values ) ) : ?>
		<section class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-home-head">
					<?php $v_ey = (string) beyondresad_get_option( 'about_values_eyebrow', '' ); ?>
					<?php if ( '' !== trim( $v_ey ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $v_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'about_values_heading', '' ) ); ?></h2>
					<?php $v_sub = (string) beyondresad_get_option( 'about_values_subtitle', '' ); ?>
					<?php if ( '' !== trim( $v_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $v_sub ); ?></p>
					<?php endif; ?>
				</div>
				<div class="br-about-values-grid">
					<?php foreach ( $about_values as $val ) : ?>
						<article class="br-about-value-card">
							<span class="br-home-step-num"><?php echo esc_html( (string) ( $val['number'] ?? '' ) ); ?></span>
							<h3><?php echo esc_html( (string) ( $val['title'] ?? '' ) ); ?></h3>
							<p><?php echo esc_html( (string) ( $val['description'] ?? '' ) ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_timeline_enabled', true ) && ! empty( $about_timeline ) ) : ?>
		<section class="br-home-section br-home-surface-bg">
			<div class="br-container">
				<div class="br-home-head">
					<?php $t_ey = (string) beyondresad_get_option( 'about_timeline_eyebrow', '' ); ?>
					<?php if ( '' !== trim( $t_ey ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $t_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'about_timeline_heading', '' ) ); ?></h2>
					<?php $t_sub = (string) beyondresad_get_option( 'about_timeline_subtitle', '' ); ?>
					<?php if ( '' !== trim( $t_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $t_sub ); ?></p>
					<?php endif; ?>
				</div>
				<div class="br-about-timeline">
					<?php foreach ( $about_timeline as $row ) : ?>
						<div class="br-about-timeline-row">
							<div class="br-about-timeline-meta">
								<span class="br-about-period"><?php echo esc_html( (string) ( $row['period'] ?? '' ) ); ?></span>
								<?php if ( ! empty( $row['organization'] ) ) : ?>
									<strong><?php echo esc_html( (string) $row['organization'] ); ?></strong>
								<?php endif; ?>
							</div>
							<div class="br-about-timeline-body">
								<h3><?php echo esc_html( (string) ( $row['role'] ?? '' ) ); ?></h3>
								<p><?php echo esc_html( (string) ( $row['summary'] ?? '' ) ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_tools_enabled', true ) && ! empty( $about_tools ) ) : ?>
		<section class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-home-head">
					<?php $tl_ey = (string) beyondresad_get_option( 'about_tools_eyebrow', '' ); ?>
					<?php if ( '' !== trim( $tl_ey ) ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $tl_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'about_tools_heading', '' ) ); ?></h2>
					<?php $tl_sub = (string) beyondresad_get_option( 'about_tools_subtitle', '' ); ?>
					<?php if ( '' !== trim( $tl_sub ) ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $tl_sub ); ?></p>
					<?php endif; ?>
				</div>
				<div class="br-about-tools-grid">
					<?php foreach ( $about_tools as $tool ) : ?>
						<div class="br-about-tool-card">
							<?php if ( ! empty( $tool['category'] ) ) : ?>
								<span class="br-about-tool-cat"><?php echo esc_html( (string) $tool['category'] ); ?></span>
							<?php endif; ?>
							<h3><?php echo esc_html( (string) ( $tool['name'] ?? '' ) ); ?></h3>
							<?php if ( ! empty( $tool['note'] ) ) : ?>
								<p><?php echo esc_html( (string) $tool['note'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'about_cta_enabled', true ) ) : ?>
		<section class="br-home-section br-home-surface-bg">
			<div class="br-container">
				<div class="br-about-cta-banner">
					<div class="br-about-cta-inner">
						<?php $c_ey = (string) beyondresad_get_option( 'about_cta_eyebrow', '' ); ?>
						<?php if ( '' !== trim( $c_ey ) ) : ?>
							<p class="br-about-cta-eyebrow"><?php echo esc_html( $c_ey ); ?></p>
						<?php endif; ?>
						<h2><?php echo esc_html( (string) beyondresad_get_option( 'about_cta_heading', '' ) ); ?></h2>
						<p class="br-about-cta-desc"><?php echo esc_html( (string) beyondresad_get_option( 'about_cta_description', '' ) ); ?></p>
						<div class="br-home-hero-actions">
							<?php $cp_txt = (string) beyondresad_get_option( 'about_cta_primary_text', '' ); ?>
							<?php if ( '' !== trim( $cp_txt ) ) : ?>
								<a class="beyondresad-gradient-btn br-home-btn-primary" href="<?php echo esc_url( beyondresad_safe_url( (string) beyondresad_get_option( 'about_cta_primary_url', '#contact' ) ) ); ?>">
									<span><?php echo esc_html( $cp_txt ); ?></span>
									<?php echo beyondresad_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php $cs_txt = (string) beyondresad_get_option( 'about_cta_secondary_text', '' ); ?>
							<?php if ( '' !== trim( $cs_txt ) ) : ?>
								<a class="br-about-btn-ghost" href="<?php echo esc_url( beyondresad_safe_url( (string) beyondresad_get_option( 'about_cta_secondary_url', '#audit' ) ) ); ?>">
									<?php echo esc_html( $cs_txt ); ?>
								</a>
							<?php endif; ?>
						</div>
						<?php if ( beyondresad_get_option( 'about_show_social', true ) && ! empty( $about_socials ) ) : ?>
							<div class="br-about-cta-social">
								<span><?php esc_html_e( 'Connect:', 'beyondresad' ); ?></span>
								<?php foreach ( $about_socials as $soc ) : ?>
									<?php
									$plat = isset( $soc['platform'] ) && isset( $platforms[ $soc['platform'] ] ) ? (string) $soc['platform'] : 'globe';
									$url  = trim( (string) ( $soc['url'] ?? '' ) );
									if ( '' === $url ) {
										continue;
									}
									$lbl = trim( (string) ( $soc['label'] ?? '' ) );
									$lbl = '' !== $lbl ? $lbl : $platforms[ $plat ];
									?>
									<a href="<?php echo esc_url( beyondresad_safe_url( $url ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $lbl ); ?>" title="<?php echo esc_attr( $lbl ); ?>">
										<?php echo beyondresad_social_icon( $plat ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
