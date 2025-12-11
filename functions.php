<?php
/**
 * Replica Taj Times Theme Functions
 */

// Add theme support
add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'custom-logo' );

// Register menus
register_nav_menus( array(
    'primary' => __( 'Primary Menu', 'replica-tajtimes' ),
) );

// Enqueue styles and scripts
function replica_tajtimes_enqueue_assets() {
    wp_enqueue_style( 'replica-tajtimes-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'replica-tajtimes-script', get_template_directory_uri() . '/js/script.js', array(), wp_get_theme()->get( 'Version' ), true );
    
    // Localize script
    wp_localize_script( 'replica-tajtimes-script', 'replicaTheme', array(
        'darkMode' => get_option( 'replica_dark_mode_default', 'light' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'replica_tajtimes_enqueue_assets' );

// Theme Customizer settings
function replica_tajtimes_customize_register( $wp_customize ) {
    // Define custom category control if not exists
    if ( ! class_exists( 'WP_Customize_Category_Control' ) ) {
        class WP_Customize_Category_Control extends WP_Customize_Control {
            public $type = 'dropdown-categories';

            public function render_content() {
                $dropdown = wp_dropdown_categories( array(
                    'name'              => '_customize-dropdown-categories-' . $this->id,
                    'echo'              => 0,
                    'show_option_none'  => __( '&mdash; Select &mdash;', 'replica-tajtimes' ),
                    'selected'          => $this->value(),
                    'hide_empty'        => false,
                    'hierarchical'      => true,
                ) );

                printf( '<label><span class="customize-control-title">%s</span>%s</label>', esc_html( $this->label ), $dropdown );
            }
        }
    }

    // Header Settings
    $wp_customize->add_section( 'replica_header', array(
        'title'    => __( 'Header Settings', 'replica-tajtimes' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'replica_logo_width', array( 'default' => 120, 'transport' => 'postMessage', 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_logo_height', array( 'default' => 40, 'transport' => 'postMessage', 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_header_sticky', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_setting( 'replica_show_search', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_setting( 'replica_show_theme_toggle', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_setting( 'replica_dark_mode_default', array( 'default' => 'light', 'sanitize_callback' => function( $v ){ return in_array( $v, array( 'light','dark' ), true ) ? $v : 'light'; } ) );

    $wp_customize->add_control( 'replica_logo_width', array( 'type' => 'number', 'section' => 'replica_header', 'label' => __( 'Logo Width (px)', 'replica-tajtimes' ), 'input_attrs' => array( 'min' => 40, 'max' => 600 ) ) );
    $wp_customize->add_control( 'replica_logo_height', array( 'type' => 'number', 'section' => 'replica_header', 'label' => __( 'Logo Height (px)', 'replica-tajtimes' ), 'input_attrs' => array( 'min' => 20, 'max' => 300 ) ) );
    $wp_customize->add_control( 'replica_header_sticky', array( 'type' => 'checkbox', 'section' => 'replica_header', 'label' => __( 'Sticky Header', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_show_search', array( 'type' => 'checkbox', 'section' => 'replica_header', 'label' => __( 'Show Search Icon', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_show_theme_toggle', array( 'type' => 'checkbox', 'section' => 'replica_header', 'label' => __( 'Show Theme Toggle', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_dark_mode_default', array( 'type' => 'select', 'section' => 'replica_header', 'label' => __( 'Default Theme Mode', 'replica-tajtimes' ), 'choices' => array( 'light' => 'Light', 'dark' => 'Dark' ) ) );

    // Helper: text -> int list
    $sanitize_ids_list = function( $value ) {
        $value = trim( (string) $value );
        if ( $value === '' ) return '';
        $parts = array_map( 'absint', array_filter( array_map( 'trim', explode( ',', $value ) ) ) );
        return implode( ',', array_filter( $parts ) );
    };

    // Row 1 Settings
    $wp_customize->add_section( 'replica_row1', array( 'title' => __( 'Row 1: Featured + Cards', 'replica-tajtimes' ), 'priority' => 40 ) );
    $wp_customize->add_setting( 'replica_row1_featured_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row1_featured_id', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row1_featured_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row1_cards_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row1_cards_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_row1_cards_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row1_cards_count', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );

    $wp_customize->add_control( 'replica_row1_featured_type', array( 'type' => 'select', 'section' => 'replica_row1', 'label' => __( 'Featured Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual' ) ) );
    $wp_customize->add_control( 'replica_row1_featured_id', array( 'type' => 'number', 'section' => 'replica_row1', 'label' => __( 'Featured Post ID', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row1_featured_category', array( 'label' => __( 'Featured Category', 'replica-tajtimes' ), 'section' => 'replica_row1' ) ) );
    $wp_customize->add_control( 'replica_row1_cards_type', array( 'type' => 'select', 'section' => 'replica_row1', 'label' => __( 'Cards Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual' ) ) );
    $wp_customize->add_control( 'replica_row1_cards_ids', array( 'type' => 'text', 'section' => 'replica_row1', 'label' => __( 'Cards Post IDs (comma-separated)', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row1_cards_category', array( 'label' => __( 'Cards Category', 'replica-tajtimes' ), 'section' => 'replica_row1' ) ) );
    $wp_customize->add_control( 'replica_row1_cards_count', array( 'type' => 'number', 'section' => 'replica_row1', 'label' => __( 'Cards Count', 'replica-tajtimes' ), 'input_attrs' => array( 'min'=>1,'max'=>12 ) ) );

    // Row 2 Columns
    $wp_customize->add_section( 'replica_row2', array( 'title' => __( 'Row 2: Two Columns', 'replica-tajtimes' ), 'priority' => 50 ) );
    // Column 1
    $wp_customize->add_setting( 'replica_row2_col1_title', array( 'default' => 'Latest News', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row2_col1_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row2_col1_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row2_col1_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_row2_col1_count', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'replica_row2_col1_title', array( 'type' => 'text', 'section' => 'replica_row2', 'label' => __( 'Col 1 Title', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row2_col1_category', array( 'label' => __( 'Col 1 Category', 'replica-tajtimes' ), 'section' => 'replica_row2' ) ) );
    $wp_customize->add_control( 'replica_row2_col1_type', array( 'type' => 'select', 'section' => 'replica_row2', 'label' => __( 'Col 1 Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual' ) ) );
    $wp_customize->add_control( 'replica_row2_col1_ids', array( 'type' => 'text', 'section' => 'replica_row2', 'label' => __( 'Col 1 Post IDs', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row2_col1_count', array( 'type' => 'number', 'section' => 'replica_row2', 'label' => __( 'Col 1 Count', 'replica-tajtimes' ), 'input_attrs' => array( 'min'=>1,'max'=>12 ) ) );

    // Column 2
    $wp_customize->add_setting( 'replica_row2_col2_title', array( 'default' => 'Maharashtra', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row2_col2_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row2_col2_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row2_col2_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_row2_col2_count', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'replica_row2_col2_title', array( 'type' => 'text', 'section' => 'replica_row2', 'label' => __( 'Col 2 Title', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row2_col2_category', array( 'label' => __( 'Col 2 Category', 'replica-tajtimes' ), 'section' => 'replica_row2' ) ) );
    $wp_customize->add_control( 'replica_row2_col2_type', array( 'type' => 'select', 'section' => 'replica_row2', 'label' => __( 'Col 2 Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual' ) ) );
    $wp_customize->add_control( 'replica_row2_col2_ids', array( 'type' => 'text', 'section' => 'replica_row2', 'label' => __( 'Col 2 Post IDs', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row2_col2_count', array( 'type' => 'number', 'section' => 'replica_row2', 'label' => __( 'Col 2 Count', 'replica-tajtimes' ), 'input_attrs' => array( 'min'=>1,'max'=>12 ) ) );

    // Row 3 Settings
    $wp_customize->add_section( 'replica_row3', array( 'title' => __( 'Row 3: Space Technology', 'replica-tajtimes' ), 'priority' => 60 ) );
    foreach ( array(3,4,'widget') as $group ) {
        // Shared settings pattern
    }
    $wp_customize->add_setting( 'replica_row3_title', array( 'default' => 'Space Technology', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row3_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row3_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual','range'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row3_date_from', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row3_date_to', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row3_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_row3_count', array( 'default' => 5, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'replica_row3_title', array( 'type' => 'text', 'section' => 'replica_row3', 'label' => __( 'Title', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row3_category', array( 'label' => __( 'Category', 'replica-tajtimes' ), 'section' => 'replica_row3' ) ) );
    $wp_customize->add_control( 'replica_row3_type', array( 'type' => 'select', 'section' => 'replica_row3', 'label' => __( 'Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual','range'=>'Date Range' ) ) );
    $wp_customize->add_control( 'replica_row3_date_from', array( 'type' => 'date', 'section' => 'replica_row3', 'label' => __( 'Date From', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row3_date_to', array( 'type' => 'date', 'section' => 'replica_row3', 'label' => __( 'Date To', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row3_ids', array( 'type' => 'text', 'section' => 'replica_row3', 'label' => __( 'Post IDs', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row3_count', array( 'type' => 'number', 'section' => 'replica_row3', 'label' => __( 'Count', 'replica-tajtimes' ), 'input_attrs' => array( 'min'=>1,'max'=>12 ) ) );

    // Row 4 Settings
    $wp_customize->add_section( 'replica_row4', array( 'title' => __( 'Row 4: Travel', 'replica-tajtimes' ), 'priority' => 70 ) );
    $wp_customize->add_setting( 'replica_row4_title', array( 'default' => 'Travel', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row4_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_row4_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual','range'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_row4_date_from', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row4_date_to', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_row4_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_row4_count', array( 'default' => 6, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'replica_row4_title', array( 'type' => 'text', 'section' => 'replica_row4', 'label' => __( 'Title', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_row4_category', array( 'label' => __( 'Category', 'replica-tajtimes' ), 'section' => 'replica_row4' ) ) );
    $wp_customize->add_control( 'replica_row4_type', array( 'type' => 'select', 'section' => 'replica_row4', 'label' => __( 'Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual','range'=>'Date Range' ) ) );
    $wp_customize->add_control( 'replica_row4_date_from', array( 'type' => 'date', 'section' => 'replica_row4', 'label' => __( 'Date From', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row4_date_to', array( 'type' => 'date', 'section' => 'replica_row4', 'label' => __( 'Date To', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row4_ids', array( 'type' => 'text', 'section' => 'replica_row4', 'label' => __( 'Post IDs', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_row4_count', array( 'type' => 'number', 'section' => 'replica_row4', 'label' => __( 'Count', 'replica-tajtimes' ), 'input_attrs' => array( 'min'=>1,'max'=>12 ) ) );

    // Widget Sidebar Settings
    $wp_customize->add_section( 'replica_widget', array( 'title' => __( 'Widget Sidebar', 'replica-tajtimes' ), 'priority' => 80 ) );
    $wp_customize->add_setting( 'replica_widget_count', array( 'default' => 7, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_widget_type', array( 'default' => 'latest', 'sanitize_callback' => function($v){ $c=array('latest','category','manual','range'); return in_array($v,$c,true)?$v:'latest'; } ) );
    $wp_customize->add_setting( 'replica_widget_date_from', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_widget_date_to', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_widget_ids', array( 'default' => '', 'sanitize_callback' => $sanitize_ids_list ) );
    $wp_customize->add_setting( 'replica_widget_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_setting( 'replica_widget_thumb_position', array( 'default' => 'right', 'sanitize_callback' => function($v){ $c=array('left','right','top'); return in_array($v,$c,true)?$v:'right'; } ) );
    $wp_customize->add_control( 'replica_widget_count', array( 'type' => 'number', 'section' => 'replica_widget', 'label' => __( 'Cards Count', 'replica-tajtimes' ), 'input_attrs' => array('min'=>1,'max'=>12) ) );
    $wp_customize->add_control( 'replica_widget_type', array( 'type' => 'select', 'section' => 'replica_widget', 'label' => __( 'Type', 'replica-tajtimes' ), 'choices' => array( 'latest'=>'Latest','category'=>'Category','manual'=>'Manual','range'=>'Date Range' ) ) );
    $wp_customize->add_control( new WP_Customize_Category_Control( $wp_customize, 'replica_widget_category', array( 'label' => __( 'Category', 'replica-tajtimes' ), 'section' => 'replica_widget' ) ) );
    $wp_customize->add_control( 'replica_widget_date_from', array( 'type' => 'date', 'section' => 'replica_widget', 'label' => __( 'Date From', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_widget_date_to', array( 'type' => 'date', 'section' => 'replica_widget', 'label' => __( 'Date To', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_widget_ids', array( 'type' => 'text', 'section' => 'replica_widget', 'label' => __( 'Post IDs', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_widget_thumb_position', array( 'type' => 'select', 'section' => 'replica_widget', 'label' => __( 'Thumbnail Position', 'replica-tajtimes' ), 'choices' => array( 'left'=>'Left','right'=>'Right','top'=>'Top' ) ) );

    // Footer Settings
    $wp_customize->add_section( 'replica_footer', array( 'title' => __( 'Footer Settings', 'replica-tajtimes' ), 'priority' => 90 ) );
    foreach ( array( 'facebook','twitter','instagram','linkedin','youtube' ) as $net ) {
        $wp_customize->add_setting( "replica_footer_{$net}", array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
        $wp_customize->add_control( "replica_footer_{$net}", array( 'type' => 'url', 'section' => 'replica_footer', 'label' => sprintf( __( '%s URL', 'replica-tajtimes' ), ucfirst( $net ) ) ) );
    }
    $wp_customize->add_setting( 'replica_footer_bottom_show', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_setting( 'replica_footer_bottom_text', array( 'default' => '© ' . date('Y') . ' All rights reserved.', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'replica_footer_bottom_position', array( 'default' => 'center', 'sanitize_callback' => function($v){ $c=array('left','center','right'); return in_array($v,$c,true)?$v:'center'; } ) );
    $wp_customize->add_control( 'replica_footer_bottom_show', array( 'type' => 'checkbox', 'section' => 'replica_footer', 'label' => __( 'Show Bottom Copyright', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_footer_bottom_text', array( 'type' => 'text', 'section' => 'replica_footer', 'label' => __( 'Bottom Text', 'replica-tajtimes' ) ) );
    $wp_customize->add_control( 'replica_footer_bottom_position', array( 'type' => 'select', 'section' => 'replica_footer', 'label' => __( 'Bottom Position', 'replica-tajtimes' ), 'choices' => array( 'left'=>'Left','center'=>'Center','right'=>'Right' ) ) );

    // Single Post Settings
    $wp_customize->add_section( 'replica_single', array( 'title' => __( 'Single Post Settings', 'replica-tajtimes' ), 'priority' => 100 ) );
    $wp_customize->add_setting( 'replica_single_show_meta', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_control( 'replica_single_show_meta', array( 'type' => 'checkbox', 'section' => 'replica_single', 'label' => __( 'Show Meta (author, date, views, reading time)', 'replica-tajtimes' ) ) );
}
add_action( 'customize_register', 'replica_tajtimes_customize_register' );

// Helper to build query args from type/category/ids/date range
function replica_tajtimes_build_query( $type, $count, $category = 0, $ids = '', $date_from = '', $date_to = '' ) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => max( 1, absint( $count ) ),
        'post_status'    => 'publish',
    );
    if ( $type === 'category' && $category ) {
        $args['cat'] = absint( $category );
    } elseif ( $type === 'manual' && $ids ) {
        $ids_arr = array_filter( array_map( 'absint', explode( ',', $ids ) ) );
        $args['post__in'] = $ids_arr;
        $args['orderby'] = 'post__in';
    } elseif ( $type === 'range' ) {
        $args['date_query'] = array( array( 'after' => $date_from ?: null, 'before' => $date_to ?: null, 'inclusive' => true ) );
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    } else {
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    }
    return $args;
}

// Register sidebars
function replica_tajtimes_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Primary Sidebar', 'replica-tajtimes' ),
        'id'            => 'primary-sidebar',
        'description'   => __( 'Main sidebar', 'replica-tajtimes' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    // Footer widget areas
    register_sidebar( array(
        'name'          => __( 'Footer Column 1', 'replica-tajtimes' ),
        'id'            => 'footer-1',
        'description'   => __( 'Footer column 1 - Description', 'replica-tajtimes' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer Column 2', 'replica-tajtimes' ),
        'id'            => 'footer-2',
        'description'   => __( 'Footer column 2 - Categories', 'replica-tajtimes' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer Column 3', 'replica-tajtimes' ),
        'id'            => 'footer-3',
        'description'   => __( 'Footer column 3 - Quick Links', 'replica-tajtimes' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer Column 4', 'replica-tajtimes' ),
        'id'            => 'footer-4',
        'description'   => __( 'Footer column 4 - Social Media', 'replica-tajtimes' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'replica_tajtimes_widgets_init' );

// Custom excerpt length
function replica_tajtimes_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'replica_tajtimes_excerpt_length' );

// Get custom logo
function replica_tajtimes_custom_logo() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $html = sprintf(
        '<a href="%1$s" class="custom-logo-link">%2$s</a>',
        esc_url( home_url( '/' ) ),
        wp_get_attachment_image( $custom_logo_id, 'full' )
    );
    return $html;
}

// Get default post thumbnail
function replica_tajtimes_get_thumbnail( $size = 'thumbnail', $class = '' ) {
    if ( has_post_thumbnail() ) {
        the_post_thumbnail( $size, array( 'class' => $class ) );
    } else {
        // Use a default placeholder image
        echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/default-post.svg' ) . '" alt="' . esc_attr( get_the_title() ) . '" class="' . esc_attr( $class ) . '" />';
    }
}

// Save dark mode preference
function replica_tajtimes_save_theme_preference() {
    if ( isset( $_POST['action'] ) && $_POST['action'] === 'save_theme_preference' && isset( $_POST['theme_mode'] ) ) {
        $theme_mode = sanitize_text_field( $_POST['theme_mode'] );
        wp_send_json_success( array( 'mode' => $theme_mode ) );
    }
    wp_die();
}
add_action( 'wp_ajax_save_theme_preference', 'replica_tajtimes_save_theme_preference' );
add_action( 'wp_ajax_nopriv_save_theme_preference', 'replica_tajtimes_save_theme_preference' );

// Show screenshot image after theme activation and try to ensure screenshot.png exists
function replica_tajtimes_show_screenshot_admin_notice() {
    // Only show once after activation
    if ( ! get_option( 'replica_tajtimes_show_screenshot' ) ) {
        // Build possible image URLs
        $root_url = get_template_directory_uri() . '/screenshot.png';
        $assets_url = get_template_directory_uri() . '/assets/screenshot.png';

        // Prefer root screenshot.png, fallback to assets if present
        $img_src = '';
        if ( file_exists( get_template_directory() . '/screenshot.png' ) ) {
            $img_src = esc_url( $root_url );
        } elseif ( file_exists( get_template_directory() . '/assets/screenshot.png' ) ) {
            $img_src = esc_url( $assets_url );
        }

        // If we have a source, render a dismissible admin notice with the image
        if ( $img_src ) {
            add_action( 'admin_notices', function() use ( $img_src ) {
                ?>
                <div class="notice notice-success is-dismissible" style="display:flex;align-items:center;gap:20px;">
                    <div style="max-width:260px;flex-shrink:0;">
                        <img src="<?php echo $img_src; ?>" style="width:100%;height:auto;border:1px solid #ddd;border-radius:6px;box-shadow:0 6px 18px rgba(0,0,0,0.08);" alt="Theme screenshot">
                    </div>
                    <div>
                        <h3 style="margin:0 0 6px;"><?php esc_html_e( 'Replica Taj Times — Screenshot', 'replica-tajtimes' ); ?></h3>
                        <p style="margin:0;"><?php esc_html_e( 'Your theme is active. This screenshot is provided from the theme folder (screenshot.png).', 'replica-tajtimes' ); ?></p>
                    </div>
                </div>
                <?php
            } );
        }

        // Mark shown so notice doesn't reappear repeatedly
        update_option( 'replica_tajtimes_show_screenshot', 1 );
    }
}
add_action( 'admin_init', 'replica_tajtimes_show_screenshot_admin_notice' );

// Attempt to copy assets/screenshot.png to theme root on activation (if writable)
function replica_tajtimes_copy_screenshot_on_activation() {
    $assets_file = get_template_directory() . '/assets/screenshot.png';
    $root_file = get_template_directory() . '/screenshot.png';

    if ( ! file_exists( $root_file ) && file_exists( $assets_file ) ) {
        // Try to use WP Filesystem if available
        if ( function_exists( 'wp_get_current_user' ) ) {
            @copy( $assets_file, $root_file );
            // Silently ignore failures; admin notice will still show assets version if present
        }
    }
}
add_action( 'after_switch_theme', 'replica_tajtimes_copy_screenshot_on_activation' );
