<?php
/**
 * Functions and definitions
 *
 */
 
if(!defined('DEV_MODE') && is_user_logged_in()){
    define('DEV_MODE', true);
}

if(!function_exists('lawgne_require_folder')){
    function lawgne_require_folder($foldername,$path = '')
    {
        if($path === '') $path = get_template_directory();
        $dir = $path . DIRECTORY_SEPARATOR . $foldername;
        if (!is_dir($dir)) {
            return;
        }
        $files = array_diff(scandir($dir), array('..', '.'));
        foreach ($files as $file) {
            $patch = $dir . DIRECTORY_SEPARATOR . $file;
            if (file_exists($patch) && strpos($file, ".php") !== false) {
                require_once $patch;
            }
        }
    }
}
lawgne_require_folder('inc');

if ( ! function_exists( 'lawgne_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
    add_action( 'after_setup_theme', 'lawgne_setup' );
	function lawgne_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'lawgne', get_template_directory() . '/languages' );
		// Custom Header
		add_theme_support( "custom-header" );
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );
		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );
		

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'primary' => esc_html__( 'Lawgne Primary', 'lawgne' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
            'script',
            'style'
		) );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( 'lawgne_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		) ) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for core custom logo.
		add_theme_support( 'custom-logo', array(
			'height'      => 45,
			'width'       => 192,
			'flex-width'  => true,
			'flex-height' => true,
		) );
		add_theme_support( 'post-formats', array(
            'video',
            'link'
		) );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );
        // Set post thumbnail size.
        set_post_thumbnail_size( 1170, 710 );
        $custom_sizes = lawgne_configs('custom_sizes'); 
        foreach ($custom_sizes as $option => $values) {
            add_image_size( $option, $values[0], $values[1], $values[2] );
        }
        
        // Add support for full and wide align images.
        add_theme_support( 'align-wide' );
  
        // Enable support for WooCommerce.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
        
        remove_theme_support('widgets-block-editor');

	}
}
 
/* Display Custom Image Sizes */
if(!function_exists('lawgne_custom_sizes')){
    add_filter('image_size_names_choose','lawgne_custom_sizes');
    function lawgne_custom_sizes($sizes){
        return array_merge($sizes, array(
            'medium_large' => esc_html__('Medium Large', 'lawgne')
        ));
    }
}
if(!function_exists('lawgne_update')){
    add_action('after_switch_theme', 'lawgne_update');
    function lawgne_update(){
        /* Change default image thumbnail sizes in wordpress */
        $thumbnail_size = lawgne_configs('thumbnails'); 
        foreach ($thumbnail_size as $values) {
            foreach ($values as $option => $value) {
                if( get_option($option, '') != $value){  
                    update_option($option, $value);
                }
            }
        }
    }
}
/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 */
// Set up the content width value based on the theme's design and stylesheet.
if(!function_exists('lawgne_content_width')){
    add_action('after_setup_theme', 'lawgne_content_width', 0);
    function lawgne_content_width(){
        $GLOBALS['content_width'] = apply_filters( 'lawgne_content_width', 1050 );
    }
}

// Add new menu Locations
add_action( 'kng_locations', function ( $kng_locations ) {
	return $kng_locations;
} );
/**
 * Register widget area.
 */
if(!function_exists('lawgne_widgets_init')){
    add_action( 'widgets_init', 'lawgne_widgets_init' );
    function lawgne_widgets_init() {
    	if(class_exists('Kngtheme_Core')){
            $all_post_type = lawgne_all_post_types();
            foreach ($all_post_type as $key => $value) {
                register_sidebar( array(
                    'name'          => sprintf( esc_html__( '%s Sidebar', 'lawgne' ), $value ),
                    'id'            => 'sidebar-'.$key,
                    'description'   => sprintf(esc_html__( 'Add widgets here to show in %1$s archive page and single %2$s page', 'lawgne' ), strtoupper(str_replace('-', ' ', $key)), $value),
                    'class'         => 'kng-post-type-widget',
                    'title_class'   => '',
                    'before_title'  => '<h4 class="widget-title"><span>',
                    'after_title'   => '</span></h4>',
                ) );
            }
            if(class_exists('WooCommerce')){
                register_sidebar( array(
                    'name'          => esc_html__( 'Product Sidebar', 'lawgne' ),
                    'id'            => 'sidebar-single-product',
                    'description'   => esc_html__( 'Add widgets here to show on ingle product sidebar', 'lawgne' ),
                    'class'         => 'kng-product-widget',
                    'title_class'   => '',
                    'before_title'  => '<h4 class="widget-title"><span>',
                    'after_title'   => '</span></h4>',
                ) );
            }
        } else {
            register_sidebar( array(
                'name'          => esc_html__( 'Blog Widgets', 'lawgne' ),
                'id'            => 'sidebar-post',
                'description'   => esc_html__( 'Add widgets here to show on blog/archives/single post page', 'lawgne' ),
                'class'         => 'kng-blog-widget',
                'title_class'   => '',
                'before_title'  => '<h4 class="widget-title"><span>',
                'after_title'   => '</span></h4>',
            ) );
            if(class_exists('WooCommerce')){
                register_sidebar( array(
                    'name'          => esc_html__( 'WooCommerce Widgets', 'lawgne' ),
                    'id'            => 'sidebar-product',
                    'description'   => esc_html__( 'Add widgets here to show on woocommerce page', 'lawgne' ),
                    'class'         => 'kng-blog-widget',
                    'title_class'   => '',
                    'before_title'  => '<h4 class="widget-title"><span>',
                    'after_title'   => '</span></h4>',
                ) );
            }
        }
    }
}
/**
 * Change default widget title structure
*/
if(!function_exists('lawgne_widgets_title')){
    add_filter('widget_display_callback', 'lawgne_widgets_structure');
    add_filter('register_sidebar_defaults', 'lawgne_widgets_structure');
    function lawgne_widgets_structure($args){
        $args = wp_parse_args($args, [
            'title_class' => ''
        ]);
        $widget_title_tag = 'h4';
        $title_class = [
            'kng-widget-title',
            'kng-heading',
            isset($args['title_class']) ? $args['title_class'] : ''
        ];
        $args['before_widget'] = '<div id="%1$s" class="kng-widget %2$s"><div class="kng-widget-inner">';
        $args['after_widget']  = '</div></div>';
        $args['before_title']  = '<'.$widget_title_tag.' class="'.trim(implode(' ', $title_class)).'">';
        $args['after_title']   = '</'.$widget_title_tag.'>';
        return $args;
    }
}
/**
 * Enqueue scripts and styles.
 */
if(!function_exists('lawgne_scripts')){
    add_action( 'wp_enqueue_scripts', 'lawgne_scripts');
    function lawgne_scripts() {
    	$theme = wp_get_theme( get_template() );
        $dev_mode   = lawgne_get_theme_opt_name('dev_mode', false);
        // google font
        wp_enqueue_style( 'lawgne-google-fonts', lawgne_fonts_url(), array(), null );
        
        wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.0.2' );
         
        wp_enqueue_style( 'animate', get_template_directory_uri() . '/assets/css/animate.css', array(), '1.0.0' );
        
        // theme font icon
        wp_enqueue_style( 'lawgne-icon', get_template_directory_uri() . '/assets/fonts/font-kngi/style.css', array(), $theme->get( 'Version' ) );
        wp_enqueue_style( 'flaticon', get_template_directory_uri() . '/assets/fonts/font-kngf/flaticon.css', array(), $theme->get( 'Version' ) );
        wp_enqueue_style( 'flaticon1', get_template_directory_uri() . '/assets/fonts/font-kngfi/flaticon1.css', array(), $theme->get( 'Version' ) );
        wp_enqueue_style( 'flaticon2', get_template_directory_uri() . '/assets/fonts/font-flaticon2/flaticon.css', array(), $theme->get( 'Version' ) );
         
        wp_register_style( 'lawgne-local-font', get_template_directory_uri() . '/assets/css/local-font.css', array(), wp_get_theme()->get( 'Version' )  );
         
        
        // theme style
        wp_enqueue_style( 'lawgne-base', get_template_directory_uri() . '/style.css', array(), $theme->get( 'Version' ) );
        wp_enqueue_style( 'lawgne', get_template_directory_uri() . '/assets/css/theme.css', array(), $theme->get( 'Version' ) );
        wp_add_inline_style( 'lawgne', lawgne_inline_styles() );
  
        // WP Comment
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }
         
        if(class_exists('Woocommerce')) {
            wp_enqueue_script( 'selectWoo' );
            wp_enqueue_style( 'select2' ); 
        }
        
        // Theme JS
        wp_enqueue_script( 'nice-select', get_template_directory_uri() . '/assets/js/nice-select.min.js', array( 'jquery' ), 'all', true );
        wp_enqueue_script( 'wow', get_template_directory_uri() . '/assets/js/wow.min.js', array( 'jquery' ), '1.0.0', true );
    	wp_enqueue_script( 'lawgne', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), $theme->get( 'Version' ), true );
    	wp_localize_script( 'lawgne', 'main_data', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
        /*
         * Elementor Widget JS
         */
        
        // Accordion
        wp_register_script('kng-accordion', get_template_directory_uri() . '/assets/js/kng-accordion.js', [ 'jquery' ], $theme->get( 'Version' ), true);
        // Counter
        wp_register_script('kng-counter', get_template_directory_uri() . '/assets/js/kng-counter.js', [ 'jquery' ], $theme->get( 'Version' ), true);
         
        // Post Grid Widget
        wp_register_script('kng-post-grid', get_template_directory_uri() . '/assets/js/kng-post-grid.js', [ 'isotope', 'jquery' ], $theme->get( 'Version' ), true);
        // Progress Bar Widget
        wp_register_script( 'kng-progressbar', get_template_directory_uri() . '/assets/js/kng-progressbar.js', [ 'jquery' ], $theme->get( 'Version' ) );
         // Swiper Slider
        wp_register_script('kng-swiper', get_template_directory_uri() . '/assets/js/kng-swiper.js', [ 'jquery' ], $theme->get( 'Version' ), true);
         
        // Galleries
        wp_register_script('kng-galleries', get_template_directory_uri() . '/assets/js/kng-galleries.js', [ 'jquery' ], $theme->get( 'Version' ), true);
        // Parallax Scroll
        wp_enqueue_script( 'parallax-scroll', get_template_directory_uri() . '/assets/js/jquery.parallax-scroll.js', array( 'jquery' ), $theme->get( 'Version' ), true );
        
        // Elementor Custom
        wp_enqueue_script('lawgne-elementor', get_template_directory_uri() . '/assets/js/kng-elementor.js', ['jquery'], $theme->get( 'Version' ), true);
        wp_enqueue_script('kng-elementor-custom-js', get_template_directory_uri() . '/assets/js/elementor-custom.js', [ 'jquery' ], $theme->get( 'Version' ), true);
    }
}
// Custom Elementor Editor
add_action( 'elementor/editor/before_enqueue_scripts', function() {
    wp_enqueue_style( 'lawgne-elementor-custom-editor', get_template_directory_uri() . '/assets/css/elementor-custom-editor.css', array(), '1.0.0' );
});

/* add admin styles */
if(!function_exists('lawgne_admin_style')){
    add_action( 'admin_enqueue_scripts', 'lawgne_admin_style' );
    function lawgne_admin_style() {
    	$theme = wp_get_theme( get_template() );
        if ( ! did_action( 'wp_enqueue_media' ) ) {
            wp_enqueue_media();
        }
    	wp_enqueue_style( 'lawgne-admin-style', get_template_directory_uri() . '/assets/css/admin.css' );
        wp_enqueue_script( 'lawgne-main-admin', get_template_directory_uri() . '/assets/js/main-admin.js', array( 'jquery' ), $theme->get( 'Version' ), true);
    }
}

/**
 * Register Google Fonts
 *
 * https://gist.github.com/kailoon/e2dc2a04a8bd5034682c
 * https://themeshaper.com/2014/08/13/how-to-add-google-fonts-to-wordpress-themes/
 *
*/
 

function lawgne_fonts_url() {  
    $fonts_url = '';
    $fonts     = array();
    $subsets   = 'latin,latin-ext';
 
    if ( 'off' !== _x( 'on', 'Karla font: on or off', 'lawgne' ) ) {
        $fonts[] = 'Karla:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap';
    }
    if ( 'off' !== _x( 'on', 'Frank+Ruhl+Libre font: on or off', 'lawgne' ) ) {
        $fonts[] = 'Frank+Ruhl+Libre:wght@300;400;500;700;900';
    }
     
    if ( $fonts ) {
        $fonts_url = add_query_arg( array(
            'family' => implode( '&family=', $fonts ),
            'subset' => urlencode( $subsets ),
        ), '//fonts.googleapis.com/css2' );
    }

    return $fonts_url;
}
  
/**
 * Incudes file
 *
*/
lawgne_require_folder('inc/theme-options');
lawgne_require_folder('inc/kng-iconpicker');
lawgne_require_folder('inc/classes');
/**
 * Additional widgets for the theme
 */
lawgne_require_folder('inc/widgets');

/**
 * Elementor
*/
lawgne_require_folder('inc/el-custom');
/**
 *  Woocommerce
 */
if(class_exists('Woocommerce')){
    lawgne_require_folder('woocommerce');
}

if(!function_exists('kng_remove_styles')){
    add_action( 'wp_enqueue_scripts', 'kng_remove_styles', 999 );
    add_action( 'wp_footer', 'kng_remove_styles', 999 );
    add_action( 'wp_header', 'kng_remove_styles', 999 );
    function kng_remove_styles() {
        $default = ['gglcptch' ];
        $styles  = apply_filters( 'kng_remove_styles', $default );
        foreach ( $styles as $style ) {
            wp_dequeue_style( $style );
            wp_deregister_style( $style );
        }
    }
}
if(!function_exists('lawgne_remove_styles')){
    add_filter('kng_remove_styles', 'lawgne_remove_styles');
    function lawgne_remove_styles($styles){
        $_styles = [
            'newsletter',
            // elementor
            'elementor-frontend-legacy',
            // woo
            'woocommerce-smallscreen',
            'woocommerce-general',
            'woocommerce-layout',
            'wc-block-vendors-style',
            'wc-block-style',
            // theme core
            'oc-css',
            'kng-main-css',
            'progressbar-lib-css',
            // language switcher
            'trp-floater-language-switcher-style',
            'trp-language-switcher-style',
            // Profile Press 
            'ppress-frontend',
            'ppress-flatpickr',
            'ppress-select2',
        ];
        $styles = array_merge($styles, $_styles);
        return $styles;
    }
}
// remove lazy load 
add_filter( 'wp_lazy_loading_enabled', '__return_false' );

//new update 1.0.5
function lawgne_get_mega_menu_builder_id(){
    $mn_id = [];
    $menus = get_terms( 'nav_menu', array( 'hide_empty' => false ) );
    if ( is_array( $menus ) && ! empty( $menus ) ) {
        foreach ( $menus as $menu ) {
            if ( is_object( $menu )){
                $menu_obj = get_term( $menu->term_id, 'nav_menu' );
                $menu = wp_get_nav_menu_object( $menu_obj ) ;
                $menu_items = wp_get_nav_menu_items( $menu->term_id, array( 'update_post_term_cache' => false ) );
                foreach ($menu_items as $menu_item) {
                    if( !empty($menu_item->kng_megaprofile)){
                        if(!in_array((int)$menu_item->kng_megaprofile, $mn_id))
                            $mn_id[] = (int)$menu_item->kng_megaprofile;
                    }
                }  
            }
        }
    }
    return $mn_id;
}

add_filter( 'kng_theme_builder_layout_ids', 'lawgne_theme_builder_layout_id' );
function lawgne_theme_builder_layout_id($layout_ids){
    //default [], 
    $header_layout        = lawgne_get_opts( 'header_layout', 'df' );
    $header_layout_sticky = lawgne_get_opts('header_sticky_layout','');
    $header_mobile_layout = lawgne_get_opts('header_mobile_layout','');
    $footer_layout        = lawgne_get_opts( 'footer_layout', 'df' );
  
    if( $header_layout != 'df' ){
        $pid = lawgne_get_id_by_slug($header_layout, 'kng-header');
        $layout_ids[] = $pid;
    }
    if( $header_layout_sticky != ''){
        $pid = lawgne_get_id_by_slug($header_layout_sticky, 'kng-header');
        $layout_ids[] = $pid;
    } 
    if( $header_mobile_layout != ''){
        $pid = lawgne_get_id_by_slug($header_mobile_layout, 'kng-header');
        $layout_ids[] = $pid;
    } 
        
    if( $footer_layout != 'df') {
        $pid = lawgne_get_id_by_slug($footer_layout, 'kng-footer'); 
        $layout_ids[] = $pid;
    }

    $mega_menu_id = lawgne_get_mega_menu_builder_id();
    
    if(!empty($mega_menu_id))
        $layout_ids = array_merge($layout_ids, $mega_menu_id);
    
    return $layout_ids;
}

add_action( 'elementor/preview/enqueue_styles', 'lawgne_add_editor_preview_style' );
function lawgne_add_editor_preview_style(){
    wp_add_inline_style( 'editor-preview', lawgne_editor_preview_inline_styles() );
}
function lawgne_editor_preview_inline_styles(){
    $theme_colors = lawgne_configs('theme_colors');
    ob_start();
        echo '.elementor-edit-area-active{';
            foreach ($theme_colors as $color => $value) {
                printf('--%1$s-color: %2$s;', str_replace('#', '',$color),  $value['value']);
            }
        echo '}';
    return ob_get_clean();
}

add_filter( 'kng_support_awesome_pro', 'lawgne_support_awesome_pro' );
function lawgne_support_awesome_pro() {
    $enable_awesome_pro = lawgne_get_theme_opt('enable_awesome_pro', '0');
    if( $enable_awesome_pro == '1')
        return true;
    return false;
}
 