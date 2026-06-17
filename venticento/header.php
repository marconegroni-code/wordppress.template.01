<?php
/**
 * The header for the theme.
 *
 * @package Venticento
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="vc-skip-link screen-reader-text" href="#vc-content"><?php esc_html_e( 'Skip to content', 'venticento' ); ?></a>

<header class="vc-header">
	<div class="vc-header__inner vc-container">

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vc-header__logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php
			$vc_logo = get_template_directory() . '/assets/img/logo.svg';
			if ( file_exists( $vc_logo ) ) {
				echo file_get_contents( $vc_logo ); // phpcs:ignore
			} else {
				echo '<span class="vc-header__logo-text">VENTICENTO</span>';
			}
			?>
		</a>

		<nav class="vc-header__nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'venticento' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'vc-header__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} else {
				// Default static navigation.
				$home_class      = is_front_page() ? ' class="active" aria-current="page"' : '';
				$interviews_link = get_post_type_archive_link( 'interview' );
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $home_class; // phpcs:ignore ?>><?php esc_html_e( 'Home', 'venticento' ); ?></a>
				<a href="<?php echo esc_url( $interviews_link ? $interviews_link : home_url( '/interviews/' ) ); ?>"><?php esc_html_e( 'Interviews', 'venticento' ); ?></a>

				<div class="vc-header__dropdown-wrap">
					<button type="button" class="vc-header__dropdown" aria-expanded="false"><?php esc_html_e( 'Categories', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
					<div class="vc-header__submenu">
						<?php
						$cats = get_terms(
							array(
								'taxonomy'   => 'art_category',
								'hide_empty' => false,
							)
						);
						if ( $cats && ! is_wp_error( $cats ) ) {
							foreach ( $cats as $cat ) {
								printf(
									'<a href="%s">%s</a>',
									esc_url( get_term_link( $cat ) ),
									esc_html( $cat->name )
								);
							}
						}
						?>
					</div>
				</div>

				<div class="vc-header__dropdown-wrap">
					<button type="button" class="vc-header__dropdown" aria-expanded="false"><?php esc_html_e( 'Artists', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
					<div class="vc-header__submenu">
						<?php
						$artists = get_posts(
							array(
								'post_type'      => 'interview',
								'posts_per_page' => 10,
							)
						);
						foreach ( $artists as $artist ) {
							printf(
								'<a href="%s">%s</a>',
								esc_url( get_permalink( $artist ) ),
								esc_html( get_the_title( $artist ) )
							);
						}
						wp_reset_postdata();
						?>
					</div>
				</div>

				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About us', 'venticento' ); ?></a>
				<?php
			}
			?>
		</nav>

		<div class="vc-header__right">
			<a href="<?php echo esc_url( home_url( '/signup/' ) ); ?>" class="vc-header__signup"><?php esc_html_e( 'Sign up', 'venticento' ); ?></a>
			<a href="https://instagram.com/" target="_blank" rel="noopener" class="vc-header__ig">
				<?php esc_html_e( 'Instagram', 'venticento' ); ?>
				<svg width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M3 9L9 3M9 3H4M9 3V8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</a>
			<button type="button" class="vc-header__search" aria-label="<?php esc_attr_e( 'Search', 'venticento' ); ?>">
				<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.4"/><path d="M12.5 12.5L16 16" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
			</button>
		</div>

	</div>

	<div class="vc-header__searchbar" hidden>
		<?php get_search_form(); ?>
	</div>
</header>

<main id="vc-content" class="vc-main">
