<?php
/**
 * Venticento functions and definitions.
 *
 * @package Venticento
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'VENTICENTO_VERSION' ) ) {
	define( 'VENTICENTO_VERSION', '1.0.0' );
}

/* ==========================================================================
   1. THEME SETUP
   ========================================================================== */

if ( ! function_exists( 'venticento_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function venticento_setup() {
		load_theme_textdomain( 'venticento', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Custom image sizes used by the cards / single page.
		add_image_size( 'vc-hero', 738, 500, true );      // Single page hero image.
		add_image_size( 'vc-card', 524, 600, true );      // Hero / featured card image.
		add_image_size( 'vc-thumb', 307, 360, true );     // Vertical small / big cards.
		add_image_size( 'vc-category', 307, 308, true );  // Category cards.

		// Navigation menus.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'venticento' ),
				'footer'  => __( 'Footer Menu', 'venticento' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'venticento_setup' );


/* ==========================================================================
   2. ENQUEUE STYLES & SCRIPTS
   ========================================================================== */

function venticento_enqueue_assets() {
	// Theme header stylesheet (required by WordPress).
	wp_enqueue_style(
		'venticento-style',
		get_stylesheet_uri(),
		array(),
		VENTICENTO_VERSION
	);

	// Main stylesheet with the full theme styles.
	wp_enqueue_style(
		'venticento-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'venticento-style' ),
		VENTICENTO_VERSION
	);

	// Main JavaScript.
	wp_enqueue_script(
		'venticento-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		VENTICENTO_VERSION,
		true
	);

	// Pass data to JS (AJAX for "Load more").
	wp_localize_script(
		'venticento-main',
		'venticentoData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'venticento_load_more' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'venticento_enqueue_assets' );


/* ==========================================================================
   3. CUSTOM POST TYPE: interview
   ========================================================================== */

function venticento_register_interview_cpt() {
	$labels = array(
		'name'                  => _x( 'Interviews', 'Post type general name', 'venticento' ),
		'singular_name'         => _x( 'Interview', 'Post type singular name', 'venticento' ),
		'menu_name'             => _x( 'Interviews', 'Admin Menu text', 'venticento' ),
		'name_admin_bar'        => _x( 'Interview', 'Add New on Toolbar', 'venticento' ),
		'add_new'               => __( 'Add New', 'venticento' ),
		'add_new_item'          => __( 'Add New Interview', 'venticento' ),
		'new_item'              => __( 'New Interview', 'venticento' ),
		'edit_item'             => __( 'Edit Interview', 'venticento' ),
		'view_item'             => __( 'View Interview', 'venticento' ),
		'all_items'             => __( 'All Interviews', 'venticento' ),
		'search_items'          => __( 'Search Interviews', 'venticento' ),
		'not_found'             => __( 'No interviews found.', 'venticento' ),
		'not_found_in_trash'    => __( 'No interviews found in Trash.', 'venticento' ),
		'featured_image'        => __( 'Cover image', 'venticento' ),
		'set_featured_image'    => __( 'Set cover image', 'venticento' ),
		'remove_featured_image' => __( 'Remove cover image', 'venticento' ),
		'archives'              => __( 'Interview archives', 'venticento' ),
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-format-quote',
		'rewrite'      => array( 'slug' => 'interviews' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest' => true,
	);

	register_post_type( 'interview', $args );
}
add_action( 'init', 'venticento_register_interview_cpt' );


/* ==========================================================================
   4. TAXONOMY: art_category
   ========================================================================== */

function venticento_register_art_category_taxonomy() {
	$labels = array(
		'name'              => _x( 'Art Categories', 'taxonomy general name', 'venticento' ),
		'singular_name'     => _x( 'Art Category', 'taxonomy singular name', 'venticento' ),
		'search_items'      => __( 'Search Art Categories', 'venticento' ),
		'all_items'         => __( 'All Art Categories', 'venticento' ),
		'edit_item'         => __( 'Edit Art Category', 'venticento' ),
		'update_item'       => __( 'Update Art Category', 'venticento' ),
		'add_new_item'      => __( 'Add New Art Category', 'venticento' ),
		'new_item_name'     => __( 'New Art Category Name', 'venticento' ),
		'menu_name'         => __( 'Art Categories', 'venticento' ),
	);

	$args = array(
		'labels'            => $labels,
		'public'            => true,
		'hierarchical'      => false,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'category' ),
		'show_in_rest'      => true,
	);

	register_taxonomy( 'art_category', array( 'interview' ), $args );
}
add_action( 'init', 'venticento_register_art_category_taxonomy' );

/**
 * Register default art_category terms.
 */
function venticento_register_default_terms() {
	$terms = array(
		'digital-painting' => 'Digital Painting',
		'disegno'          => 'Disegno',
		'illustrazione'    => 'Illustrazione',
		'graffiti'         => 'Graffiti',
		'happening'        => 'Happening',
		'pittura'          => 'Pittura',
		'performance'      => 'Performance',
		'scultura'         => 'Scultura',
		'installazioni'    => 'Installazioni',
		'fotografia'       => 'Fotografia',
	);

	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'art_category' ) ) {
			wp_insert_term( $name, 'art_category', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'init', 'venticento_register_default_terms', 11 );


/* ==========================================================================
   5. ACF FIELDS (registered via PHP for portability)
   ========================================================================== */

function venticento_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// --- Interview fields ---
	acf_add_local_field_group(
		array(
			'key'      => 'group_venticento_interview',
			'title'    => __( 'Interview details', 'venticento' ),
			'fields'   => array(
				array(
					'key'   => 'field_vc_read_time',
					'label' => __( 'Tempo di lettura', 'venticento' ),
					'name'  => 'vc_read_time',
					'type'  => 'text',
					'instructions' => __( 'Esempio: "12 minutes read"', 'venticento' ),
				),
				array(
					'key'   => 'field_vc_author_name',
					'label' => __( 'Nome autore (redattore)', 'venticento' ),
					'name'  => 'vc_author_name',
					'type'  => 'text',
					'instructions' => __( 'Esempio: "Giada Padoan"', 'venticento' ),
				),
				array(
					'key'           => 'field_vc_hero_image',
					'label'         => __( 'Immagine hero (grande)', 'venticento' ),
					'name'          => 'vc_hero_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Immagine principale larga per la single page (738x500px).', 'venticento' ),
				),
				array(
					'key'           => 'field_vc_is_featured',
					'label'         => __( 'Articolo in evidenza (hero Home)', 'venticento' ),
					'name'          => 'vc_is_featured',
					'type'          => 'true_false',
					'ui'            => 1,
					'instructions'  => __( 'Solo 1 articolo dovrebbe avere questo flag attivo.', 'venticento' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'interview',
					),
				),
			),
		)
	);

	// --- Art category term: image ---
	acf_add_local_field_group(
		array(
			'key'      => 'group_venticento_term',
			'title'    => __( 'Category image', 'venticento' ),
			'fields'   => array(
				array(
					'key'           => 'field_vc_category_image',
					'label'         => __( 'Immagine categoria', 'venticento' ),
					'name'          => 'vc_category_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_vc_category_subtitle',
					'label' => __( 'Sottotitolo (es. "artwork by Valentina Bobbo")', 'venticento' ),
					'name'  => 'vc_category_subtitle',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'art_category',
					),
				),
			),
		)
	);

	// --- Options page fields (About section in Home) ---
	acf_add_local_field_group(
		array(
			'key'      => 'group_venticento_options',
			'title'    => __( 'Home – About section', 'venticento' ),
			'fields'   => array(
				array(
					'key'   => 'field_vc_about_text',
					'label' => __( 'Testo sezione About (Home)', 'venticento' ),
					'name'  => 'vc_about_text',
					'type'  => 'wysiwyg',
				),
				array(
					'key'           => 'field_vc_about_image',
					'label'         => __( 'Immagine sezione About (Home)', 'venticento' ),
					'name'          => 'vc_about_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'venticento-options',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'venticento_register_acf_fields' );

/**
 * Register the ACF options page.
 */
function venticento_register_options_page() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page(
			array(
				'page_title' => __( 'Venticento Options', 'venticento' ),
				'menu_title' => __( 'Venticento', 'venticento' ),
				'menu_slug'  => 'venticento-options',
				'capability' => 'edit_posts',
				'icon_url'   => 'dashicons-art',
			)
		);
	}
}
add_action( 'acf/init', 'venticento_register_options_page' );


/* ==========================================================================
   6. HELPER FUNCTIONS
   ========================================================================== */

/**
 * Get an ACF field value with a graceful fallback when ACF is not active.
 *
 * @param string $field   Field name.
 * @param mixed  $post_id Post/term ID or 'option'.
 * @param mixed  $default Default value.
 * @return mixed
 */
function venticento_get_field( $field, $post_id = false, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field, $post_id );
		return ( null === $value || false === $value || '' === $value ) ? $default : $value;
	}

	// Fallback to native post meta for simple fields.
	if ( is_numeric( $post_id ) || false === $post_id ) {
		$value = get_post_meta( $post_id ? $post_id : get_the_ID(), $field, true );
		return '' !== $value ? $value : $default;
	}

	return $default;
}

/**
 * Output the first art_category name for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function venticento_get_category_label( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'art_category' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Render a tag/label component.
 *
 * @param string $label Tag text.
 * @param bool   $big   Use the big variant.
 */
function venticento_render_tag( $label, $big = false ) {
	if ( '' === $label ) {
		return;
	}
	get_template_part(
		'template-parts/components/tag',
		null,
		array(
			'label' => $label,
			'big'   => $big,
		)
	);
}


/* ==========================================================================
   7. EXCERPT TWEAKS
   ========================================================================== */

function venticento_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'venticento_excerpt_length' );

function venticento_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'venticento_excerpt_more' );


/* ==========================================================================
   8. AJAX: LOAD MORE (Latest Articles / Archive)
   ========================================================================== */

function venticento_load_more_handler() {
	check_ajax_referer( 'venticento_load_more', 'nonce' );

	$paged  = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$ppp    = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : 6;

	$args = array(
		'post_type'      => 'interview',
		'post_status'    => 'publish',
		'posts_per_page' => $ppp,
		'offset'         => $offset + ( ( $paged - 1 ) * $ppp ),
	);

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/cards/card-vertical-big' );
		}
	}
	wp_reset_postdata();

	$max_pages = (int) ceil( ( $query->found_posts ) / $ppp );

	wp_send_json(
		array(
			'has_more' => $paged < $max_pages,
		)
	);
}
add_action( 'wp_ajax_venticento_load_more', 'venticento_load_more_handler' );
add_action( 'wp_ajax_nopriv_venticento_load_more', 'venticento_load_more_handler' );


/* ==========================================================================
   9. ARCHIVE FILTERS (apply ?author / ?year / ?orderby on interview archive)
   ========================================================================== */

function venticento_filter_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( is_post_type_archive( 'interview' ) || is_tax( 'art_category' ) ) {
		$query->set( 'posts_per_page', 12 );

		// Filter by editor author name (ACF vc_author_name).
		if ( ! empty( $_GET['vc_author'] ) ) {
			$meta_query   = (array) $query->get( 'meta_query' );
			$meta_query[] = array(
				'key'     => 'vc_author_name',
				'value'   => sanitize_text_field( wp_unslash( $_GET['vc_author'] ) ),
				'compare' => '=',
			);
			$query->set( 'meta_query', $meta_query );
		}

		// Filter by year.
		if ( ! empty( $_GET['vc_year'] ) ) {
			$query->set( 'year', absint( $_GET['vc_year'] ) );
		}

		// Ordering.
		if ( ! empty( $_GET['vc_order'] ) && 'oldest' === $_GET['vc_order'] ) {
			$query->set( 'order', 'ASC' );
		}
	}
}
add_action( 'pre_get_posts', 'venticento_filter_archive_query' );


/* ==========================================================================
   10. ACTIVATION: FLUSH REWRITE RULES
   ========================================================================== */

function venticento_rewrite_flush() {
	venticento_register_interview_cpt();
	venticento_register_art_category_taxonomy();
	venticento_register_default_terms();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'venticento_rewrite_flush' );
