<?php
/**
 * Full footer: newsletter block + dark footer + copyright bar.
 *
 * @package Venticento
 */

$vc_categories = get_terms(
	array(
		'taxonomy'   => 'art_category',
		'hide_empty' => false,
	)
);
$vc_interviews_link = get_post_type_archive_link( 'interview' );
$vc_interviews_link = $vc_interviews_link ? $vc_interviews_link : home_url( '/interviews/' );
?>

<!-- BLOCCO 1 — Newsletter -->
<section class="vc-newsletter">
	<div class="vc-container vc-newsletter__inner">
		<h2 class="vc-newsletter__title"><?php esc_html_e( 'Stay inspired by young Milan artists', 'venticento' ); ?></h2>
		<p class="vc-newsletter__subtitle">
			<?php esc_html_e( 'Subscribe to our newsletter and receive the freshest interviews and stories about the young art scene of Milan, straight to your inbox.', 'venticento' ); ?>
		</p>
		<form class="vc-newsletter__form" action="#" method="post">
			<label for="vc-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'venticento' ); ?></label>
			<input type="email" id="vc-newsletter-email" name="email" class="vc-newsletter__input" placeholder="<?php esc_attr_e( 'Your email address', 'venticento' ); ?>" required>
			<button type="submit" class="vc-btn vc-btn--primary">
				<?php esc_html_e( 'Subscribe', 'venticento' ); ?>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M2 7H12M12 7L8 3M12 7L8 11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</form>
	</div>
</section>

<!-- BLOCCO 2 — Footer scuro -->
<footer class="vc-footer">
	<div class="vc-container vc-footer__inner">

		<div class="vc-footer__col vc-footer__col--logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vc-footer__logo">
				<span class="vc-footer__logo-text">VENTICENTO</span>
			</a>
		</div>

		<div class="vc-footer__col">
			<h3 class="vc-footer__heading"><?php esc_html_e( 'Sitemap', 'venticento' ); ?></h3>
			<ul class="vc-footer__list">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'venticento' ); ?></a></li>
				<li><a href="<?php echo esc_url( $vc_interviews_link ); ?>"><?php esc_html_e( 'Interviews', 'venticento' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/artists/' ) ); ?>"><?php esc_html_e( 'Artists', 'venticento' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About us', 'venticento' ); ?></a></li>
			</ul>
		</div>

		<div class="vc-footer__col">
			<h3 class="vc-footer__heading"><?php esc_html_e( 'Categories', 'venticento' ); ?></h3>
			<ul class="vc-footer__list vc-footer__list--cols">
				<?php
				if ( $vc_categories && ! is_wp_error( $vc_categories ) ) {
					foreach ( $vc_categories as $vc_cat ) {
						printf(
							'<li><a href="%s">%s</a></li>',
							esc_url( get_term_link( $vc_cat ) ),
							esc_html( $vc_cat->name )
						);
					}
				}
				?>
			</ul>
		</div>

		<div class="vc-footer__col vc-footer__col--contact">
			<h3 class="vc-footer__heading"><?php esc_html_e( 'Contact us', 'venticento' ); ?></h3>
			<a href="mailto:venticentoartmagazine@gmail.com" class="vc-footer__mail">
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="1.5" y="3" width="13" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M2 4L8 8.5L14 4" stroke="currentColor" stroke-width="1.2"/></svg>
				venticentoartmagazine@gmail.com
			</a>

			<ul class="vc-footer__list vc-footer__legal">
				<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'General terms &amp; conditions', 'venticento' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'venticento' ); ?></a></li>
			</ul>

			<div class="vc-footer__social">
				<a href="https://behance.net/" target="_blank" rel="noopener" aria-label="Behance">
					<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M6.5 4.2c.9 0 1.6.2 2 .6.4.4.6.9.6 1.5 0 .6-.3 1.1-.9 1.4.7.3 1.1.9 1.1 1.8 0 .7-.2 1.2-.7 1.6-.5.4-1.2.5-2 .5H2V4.2h4.5zM4 6.6h2c.7 0 1-.2 1-.7s-.3-.7-1-.7H4v1.4zm0 3.2h2.1c.8 0 1.1-.3 1.1-.8s-.3-.8-1.1-.8H4v1.6zM14 8.4c0 .1 0 .3 0 .4h-3.3c0 .6.4 1 1 1 .4 0 .7-.1.9-.5h1.3c-.3 1-1.1 1.6-2.2 1.6-1.4 0-2.3-.9-2.3-2.4s.9-2.4 2.3-2.4c1.4 0 2.3 1 2.3 2.3zm-3.3-.5h2c-.1-.5-.5-.8-1-.8s-.9.3-1 .8zM10.5 5h2.8v.7h-2.8V5z"/></svg>
				</a>
				<a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
					<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="2" y="2" width="12" height="12" rx="3.5" stroke="currentColor" stroke-width="1.2"/><circle cx="8" cy="8" r="2.8" stroke="currentColor" stroke-width="1.2"/><circle cx="11.4" cy="4.6" r=".8" fill="currentColor"/></svg>
				</a>
				<a href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn">
					<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.5 2a1.3 1.3 0 100 2.6A1.3 1.3 0 003.5 2zM2.4 5.6h2.2V14H2.4V5.6zM6.4 5.6h2.1v1.1h.03c.3-.5 1-1.1 2.1-1.1 2.2 0 2.6 1.4 2.6 3.3V14h-2.2v-3.6c0-.9 0-2-1.2-2s-1.4.9-1.4 1.9V14H6.4V5.6z"/></svg>
				</a>
			</div>
		</div>

	</div>

	<!-- Copyright bar -->
	<div class="vc-copyright">
		<div class="vc-container vc-copyright__inner">
			<span class="vc-copyright__left">
				<?php
				printf(
					/* translators: %s: location in bold */
					esc_html__( 'Online magazine about young Artists in %s', 'venticento' ),
					'<strong>' . esc_html__( 'Milan, Italy', 'venticento' ) . '</strong>'
				);
				?>
			</span>
			<span class="vc-copyright__right">
				<?php
				printf(
					/* translators: %s: current year */
					esc_html__( 'Copyright © %s VENTICENTO. All rights reserved.', 'venticento' ),
					esc_html( gmdate( 'Y' ) )
				);
				?>
			</span>
		</div>
	</div>
</footer>
