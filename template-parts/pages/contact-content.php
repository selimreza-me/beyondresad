<?php
/**
 * Contact Page Template Part — All Direct Channels (Strictly Zero Forms).
 *
 * @package Beyondresad
 * @since   3.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$facts = array();
for ( $fi = 1; $fi <= 4; $fi++ ) {
	$fl = trim( (string) beyondresad_get_option( "contact_fact{$fi}_label", '' ) );
	$fv = trim( (string) beyondresad_get_option( "contact_fact{$fi}_value", '' ) );
	if ( '' !== $fl || '' !== $fv ) {
		$facts[] = array( 'label' => $fl, 'value' => $fv );
	}
}

$channels     = beyondresad_get_option( 'contact_channels', array() );
$channels     = is_array( $channels ) ? $channels : array();
$prep_items   = beyondresad_get_option( 'contact_prep_items', array() );
$prep_items   = is_array( $prep_items ) ? $prep_items : array();
$soc_links    = beyondresad_get_option( 'contact_social_links', array() );
$soc_links    = is_array( $soc_links ) ? $soc_links : array();
$hours_rows   = beyondresad_get_option( 'contact_hours_rows', array() );
$hours_rows   = is_array( $hours_rows ) ? $hours_rows : array();
$routing_rows = beyondresad_get_option( 'contact_routing_rows', array() );
$routing_rows = is_array( $routing_rows ) ? $routing_rows : array();
$contact_faqs = beyondresad_get_option( 'contact_faqs', array() );
$contact_faqs = is_array( $contact_faqs ) ? $contact_faqs : array();
$platforms    = beyondresad_get_social_platforms();
$icon_map     = beyondresad_get_contact_channel_icons();
?>

<div class="br-contact-page">
	<?php if ( beyondresad_get_option( 'contact_hero_enabled', true ) ) : ?>
		<section class="br-contact-hero">
			<div class="br-container">
				<div class="br-contact-hero-grid">
					<div class="br-contact-hero-copy">
						<?php $eyebrow = trim( (string) beyondresad_get_option( 'contact_hero_eyebrow', '' ) ); ?>
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="br-home-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
						<?php endif; ?>
						<h1 class="br-contact-title"><?php echo esc_html( (string) beyondresad_get_option( 'contact_hero_heading', '' ) ); ?></h1>
						<p class="br-contact-lead"><?php echo esc_html( (string) beyondresad_get_option( 'contact_hero_lead', '' ) ); ?></p>
						<div class="br-home-hero-actions">
							<?php
							$p_txt = trim( (string) beyondresad_get_option( 'contact_primary_cta_text', '' ) );
							$p_url = beyondresad_safe_url( (string) beyondresad_get_option( 'contact_primary_cta_url', '' ) );
							$p_ext = (bool) preg_match( '/^https?:\/\//i', $p_url );
							?>
							<?php if ( '' !== $p_txt && '' !== $p_url ) : ?>
								<a class="beyondresad-gradient-btn br-home-btn-primary" href="<?php echo esc_url( $p_url ); ?>"<?php echo $p_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<span><?php echo esc_html( $p_txt ); ?></span>
									<?php echo beyondresad_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php
							$s_txt = trim( (string) beyondresad_get_option( 'contact_secondary_cta_text', '' ) );
							$s_url = beyondresad_safe_url( (string) beyondresad_get_option( 'contact_secondary_cta_url', '' ) );
							$s_ext = (bool) preg_match( '/^https?:\/\//i', $s_url );
							?>
							<?php if ( '' !== $s_txt && '' !== $s_url ) : ?>
								<a class="br-home-btn-secondary" href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo beyondresad_social_icon( 'whatsapp', 'br-contact-btn-ic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $s_txt ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<aside class="br-contact-status-card" aria-label="<?php esc_attr_e( 'Availability summary', 'beyondresad' ); ?>">
						<div class="br-contact-accent-bar" aria-hidden="true"></div>
						<div class="br-contact-status-list">
							<div class="br-contact-status-row">
								<span class="br-contact-status-lbl"><?php echo esc_html( (string) beyondresad_get_option( 'contact_status_label', 'Availability' ) ); ?></span>
								<strong class="br-contact-status-val"><?php echo esc_html( (string) beyondresad_get_option( 'contact_status_value', '' ) ); ?></strong>
							</div>
							<div class="br-contact-status-row">
								<span class="br-contact-status-lbl"><?php echo esc_html( (string) beyondresad_get_option( 'contact_response_label', 'Typical Reply Time' ) ); ?></span>
								<strong class="br-contact-status-val is-num"><?php echo esc_html( (string) beyondresad_get_option( 'contact_response_value', '' ) ); ?></strong>
							</div>
							<div class="br-contact-status-row">
								<span class="br-contact-status-lbl"><?php echo esc_html( (string) beyondresad_get_option( 'contact_hours_short_label', 'Working Window' ) ); ?></span>
								<span class="br-contact-status-sub is-num"><?php echo esc_html( (string) beyondresad_get_option( 'contact_hours_short_value', '' ) ); ?></span>
							</div>
						</div>
					</aside>
				</div>

				<?php if ( ! empty( $facts ) ) : ?>
					<div class="br-about-facts">
						<?php foreach ( $facts as $fact ) : ?>
							<div class="br-about-fact">
								<span><?php echo esc_html( $fact['label'] ); ?></span>
								<strong class="is-num"><?php echo esc_html( $fact['value'] ); ?></strong>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'contact_channels_enabled', true ) && ! empty( $channels ) ) : ?>
		<section id="channels" class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-home-head">
					<?php $ch_ey = trim( (string) beyondresad_get_option( 'contact_channels_eyebrow', '' ) ); ?>
					<?php if ( '' !== $ch_ey ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $ch_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'contact_channels_heading', '' ) ); ?></h2>
					<?php $ch_sub = trim( (string) beyondresad_get_option( 'contact_channels_subtitle', '' ) ); ?>
					<?php if ( '' !== $ch_sub ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $ch_sub ); ?></p>
					<?php endif; ?>
				</div>

				<div class="br-contact-channels-grid">
					<?php foreach ( $channels as $ch ) : ?>
						<?php
						$ic_key   = isset( $ch['icon'] ) && isset( $icon_map[ $ch['icon'] ] ) ? (string) $ch['icon'] : 'message';
						$ch_url   = beyondresad_safe_url( (string) ( $ch['url'] ?? '' ) );
						$ch_ext   = (bool) preg_match( '/^https?:\/\//i', $ch_url );
						$ch_title = (string) ( $ch['title'] ?? '' );
						$ch_val   = trim( (string) ( $ch['value'] ?? '' ) );
						$ch_btn   = trim( (string) ( $ch['action_label'] ?? '' ) );
						$ch_copy  = ! empty( $ch['copyable'] ) && '' !== $ch_val;
						?>
						<article class="br-contact-ch-card">
							<div class="br-contact-ch-body">
								<div class="br-contact-ch-top">
									<span class="br-contact-ch-icon" aria-hidden="true">
										<?php echo beyondresad_contact_channel_icon( $ic_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<?php if ( ! empty( $ch['category'] ) ) : ?>
										<span class="br-contact-ch-cat"><?php echo esc_html( (string) $ch['category'] ); ?></span>
									<?php endif; ?>
								</div>
								<h3><?php echo esc_html( $ch_title ); ?></h3>
								<?php if ( '' !== $ch_val ) : ?>
									<div class="br-contact-ch-val"><?php echo esc_html( $ch_val ); ?></div>
								<?php endif; ?>
								<?php if ( ! empty( $ch['note'] ) ) : ?>
									<p><?php echo esc_html( (string) $ch['note'] ); ?></p>
								<?php endif; ?>
							</div>

							<div class="br-contact-ch-actions">
								<a class="br-contact-ch-link" href="<?php echo esc_url( $ch_url ); ?>"<?php echo $ch_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<span><?php echo esc_html( '' !== $ch_btn ? $ch_btn : $ch_title ); ?></span>
									<span aria-hidden="true">&nearr;</span>
								</a>
								<?php if ( $ch_copy ) : ?>
									<button type="button" class="br-contact-copy-btn" data-br-copy-value="<?php echo esc_attr( $ch_val ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Copy %s', 'beyondresad' ), $ch_title ) ); ?>">
										<?php esc_html_e( 'Copy', 'beyondresad' ); ?>
									</button>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'contact_meeting_enabled', true ) ) : ?>
		<section class="br-home-section br-home-surface-bg">
			<div class="br-container">
				<div class="br-contact-meeting-grid">
					<div class="br-contact-meeting-banner">
						<div>
							<?php $mt_ey = trim( (string) beyondresad_get_option( 'contact_meeting_eyebrow', '' ) ); ?>
							<?php if ( '' !== $mt_ey ) : ?>
								<p class="br-about-cta-eyebrow"><?php echo esc_html( $mt_ey ); ?></p>
							<?php endif; ?>
							<h2><?php echo esc_html( (string) beyondresad_get_option( 'contact_meeting_heading', '' ) ); ?></h2>
							<p class="br-about-cta-desc"><?php echo esc_html( (string) beyondresad_get_option( 'contact_meeting_description', '' ) ); ?></p>
							<?php $mt_meta = trim( (string) beyondresad_get_option( 'contact_meeting_meta', '' ) ); ?>
							<?php if ( '' !== $mt_meta ) : ?>
								<p class="br-contact-meeting-meta"><?php echo esc_html( $mt_meta ); ?></p>
							<?php endif; ?>
						</div>
						<div class="br-home-hero-actions">
							<?php
							$mp_txt = trim( (string) beyondresad_get_option( 'contact_meeting_primary_text', '' ) );
							$mp_url = beyondresad_safe_url( (string) beyondresad_get_option( 'contact_meeting_primary_url', '' ) );
							$mp_ext = (bool) preg_match( '/^https?:\/\//i', $mp_url );
							?>
							<?php if ( '' !== $mp_txt && '' !== $mp_url ) : ?>
								<a class="beyondresad-gradient-btn br-home-btn-primary" href="<?php echo esc_url( $mp_url ); ?>"<?php echo $mp_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo beyondresad_contact_channel_icon( 'calendar', 'br-contact-btn-ic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $mp_txt ); ?></span>
								</a>
							<?php endif; ?>
							<?php
							$ms_txt = trim( (string) beyondresad_get_option( 'contact_meeting_secondary_text', '' ) );
							$ms_url = beyondresad_safe_url( (string) beyondresad_get_option( 'contact_meeting_secondary_url', '' ) );
							$ms_ext = (bool) preg_match( '/^https?:\/\//i', $ms_url );
							?>
							<?php if ( '' !== $ms_txt && '' !== $ms_url ) : ?>
								<a class="br-about-btn-ghost" href="<?php echo esc_url( $ms_url ); ?>"<?php echo $ms_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo esc_html( $ms_txt ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<div class="br-contact-prep-card">
						<h3><?php echo esc_html( (string) beyondresad_get_option( 'contact_prep_heading', '' ) ); ?></h3>
						<div class="br-contact-prep-list">
							<?php foreach ( $prep_items as $p_item ) : ?>
								<div class="br-contact-prep-row">
									<span class="br-contact-prep-lbl"><?php echo esc_html( (string) ( $p_item['label'] ?? '' ) ); ?></span>
									<p><?php echo esc_html( (string) ( $p_item['detail'] ?? '' ) ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'contact_social_enabled', true ) && ! empty( $soc_links ) ) : ?>
		<section class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-home-head">
					<?php $sc_ey = trim( (string) beyondresad_get_option( 'contact_social_eyebrow', '' ) ); ?>
					<?php if ( '' !== $sc_ey ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $sc_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'contact_social_heading', '' ) ); ?></h2>
					<?php $sc_sub = trim( (string) beyondresad_get_option( 'contact_social_subtitle', '' ) ); ?>
					<?php if ( '' !== $sc_sub ) : ?>
						<p class="br-home-sub"><?php echo esc_html( $sc_sub ); ?></p>
					<?php endif; ?>
				</div>

				<div class="br-contact-socials-grid">
					<?php foreach ( $soc_links as $soc ) : ?>
						<?php
						$plat = isset( $soc['platform'] ) && isset( $platforms[ $soc['platform'] ] ) ? (string) $soc['platform'] : 'globe';
						$url  = trim( (string) ( $soc['url'] ?? '' ) );
						if ( '' === $url ) {
							continue;
						}
						$lbl  = trim( (string) ( $soc['label'] ?? '' ) );
						$lbl  = '' !== $lbl ? $lbl : $platforms[ $plat ];
						$disp = rtrim( preg_replace( '#^https?://(www\.)?#i', '', $url ) ?: $url, '/' );
						?>
						<a class="br-contact-social-card" href="<?php echo esc_url( beyondresad_safe_url( $url ) ); ?>" target="_blank" rel="noopener noreferrer">
							<span class="br-contact-ch-icon is-sm" aria-hidden="true">
								<?php echo beyondresad_social_icon( $plat ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<span class="br-contact-social-meta">
								<strong><?php echo esc_html( $lbl ); ?></strong>
								<small><?php echo esc_html( $disp ); ?></small>
							</span>
							<span class="br-contact-social-arrow" aria-hidden="true">&nearr;</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'contact_details_enabled', true ) ) : ?>
		<section class="br-home-section br-home-surface-bg">
			<div class="br-container">
				<div class="br-home-head">
					<?php $dt_ey = trim( (string) beyondresad_get_option( 'contact_details_eyebrow', '' ) ); ?>
					<?php if ( '' !== $dt_ey ) : ?>
						<p class="br-home-eyebrow"><?php echo esc_html( $dt_ey ); ?></p>
					<?php endif; ?>
					<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'contact_details_heading', '' ) ); ?></h2>
				</div>

				<div class="br-contact-details-grid">
					<div class="br-contact-detail-card">
						<div>
							<h3><?php echo esc_html( (string) beyondresad_get_option( 'contact_office_title', 'Base Location' ) ); ?></h3>
							<p class="br-contact-office-addr"><?php echo esc_html( (string) beyondresad_get_option( 'contact_office_address', '' ) ); ?></p>
							<?php $off_note = trim( (string) beyondresad_get_option( 'contact_office_note', '' ) ); ?>
							<?php if ( '' !== $off_note ) : ?>
								<p class="br-contact-office-note"><?php echo esc_html( $off_note ); ?></p>
							<?php endif; ?>
						</div>
						<?php
						$map_lbl = trim( (string) beyondresad_get_option( 'contact_office_map_label', '' ) );
						$map_url = beyondresad_safe_url( (string) beyondresad_get_option( 'contact_office_map_url', '' ) );
						?>
						<?php if ( '' !== $map_lbl && '' !== $map_url ) : ?>
							<a class="br-contact-map-link" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $map_lbl ); ?> &nearr;
							</a>
						<?php endif; ?>
					</div>

					<div class="br-contact-detail-card">
						<h3><?php echo esc_html( (string) beyondresad_get_option( 'contact_hours_title', 'Working Hours' ) ); ?></h3>
						<div class="br-contact-ledger">
							<?php foreach ( $hours_rows as $hr ) : ?>
								<div class="br-contact-ledger-row">
									<span><?php echo esc_html( (string) ( $hr['label'] ?? '' ) ); ?></span>
									<strong class="is-num is-muted"><?php echo esc_html( (string) ( $hr['detail'] ?? '' ) ); ?></strong>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="br-contact-detail-card">
						<h3><?php echo esc_html( (string) beyondresad_get_option( 'contact_routing_title', 'Best Channel by Inquiry' ) ); ?></h3>
						<div class="br-contact-ledger">
							<?php foreach ( $routing_rows as $rt ) : ?>
								<div class="br-contact-ledger-row">
									<span><?php echo esc_html( (string) ( $rt['label'] ?? '' ) ); ?></span>
									<strong class="is-link"><?php echo esc_html( (string) ( $rt['detail'] ?? '' ) ); ?></strong>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( beyondresad_get_option( 'contact_faq_enabled', true ) && ! empty( $contact_faqs ) ) : ?>
		<section class="br-home-section br-home-surface-card">
			<div class="br-container">
				<div class="br-contact-faq-wrap">
					<div class="br-home-head br-contact-faq-head">
						<?php $fq_ey = trim( (string) beyondresad_get_option( 'contact_faq_eyebrow', '' ) ); ?>
						<?php if ( '' !== $fq_ey ) : ?>
							<p class="br-home-eyebrow"><?php echo esc_html( $fq_ey ); ?></p>
						<?php endif; ?>
						<h2 class="br-home-h2"><?php echo esc_html( (string) beyondresad_get_option( 'contact_faq_heading', '' ) ); ?></h2>
						<?php $fq_sub = trim( (string) beyondresad_get_option( 'contact_faq_subtitle', '' ) ); ?>
						<?php if ( '' !== $fq_sub ) : ?>
							<p class="br-home-sub"><?php echo esc_html( $fq_sub ); ?></p>
						<?php endif; ?>
					</div>

					<div class="br-home-faq-list" data-br-faq-list>
						<?php foreach ( $contact_faqs as $f_idx => $faq ) : ?>
							<?php $is_first = ( 0 === $f_idx ); ?>
							<div class="br-home-faq-item<?php echo $is_first ? ' is-open' : ''; ?>" data-br-faq-item>
								<button type="button" class="br-home-faq-trigger" data-br-faq-btn aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
									<span><?php echo esc_html( (string) ( $faq['question'] ?? '' ) ); ?></span>
									<span class="br-home-faq-chevron" aria-hidden="true">&#9662;</span>
								</button>
								<div class="br-home-faq-panel"<?php echo $is_first ? '' : ' hidden'; ?>>
									<p><?php echo esc_html( (string) ( $faq['answer'] ?? '' ) ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
