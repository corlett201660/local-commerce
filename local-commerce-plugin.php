<?php
/**
 * Plugin Name:       Local Commerce Essentials
 * Plugin URI:        https://qrjournal.org/
 * Description:       Creates a "Local Business" post type with categories, custom fields, photo galleries, and an advanced, synergy-styled archive shortcode.
 * Version:           3.0.0
 * Author:            QRQ Network
 * License:           GPL v2 or later
 * Text Domain:       local-commerce
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

// =============================================================================
// 1. POST TYPE AND TAXONOMY REGISTRATION
// =============================================================================
function lce_register_business_post_type() {
    $labels = [
        'name'                  => _x( 'Local Businesses', 'Post Type General Name', 'local-commerce' ),
        'singular_name'         => _x( 'Local Business', 'Post Type Singular Name', 'local-commerce' ),
        'menu_name'             => __( 'Local Businesses', 'local-commerce' ),
        'all_items'             => __( 'All Businesses', 'local-commerce' ),
        'add_new_item'          => __( 'Add New Business', 'local-commerce' ),
        'add_new'               => __( 'Add New', 'local-commerce' ),
        'edit_item'             => __( 'Edit Business', 'local-commerce' ),
        'update_item'           => __( 'Update Business', 'local-commerce' ),
        'search_items'          => __( 'Search Business', 'local-commerce' ),
        'not_found'             => __( 'Not found', 'local-commerce' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'local-commerce' ),
        'featured_image'        => __( 'Business Logo or Photo', 'local-commerce' ),
        'set_featured_image'    => __( 'Set business logo', 'local-commerce' ),
        'remove_featured_image' => __( 'Remove business logo', 'local-commerce' ),
    ];
    $args = [
        'label'                 => __( 'Local Business', 'local-commerce' ),
        'description'           => __( 'A post type for local businesses and services.', 'local-commerce' ),
        'labels'                => $labels,
        'supports'              => ['title', 'editor', 'excerpt', 'thumbnail'],
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-store',
        'has_archive'           => true,
        'rewrite'               => ['slug' => 'business'],
    ];
    register_post_type( 'local_business', $args );
}
add_action( 'init', 'lce_register_business_post_type', 0 );

function lce_register_business_taxonomy() {
    $labels = [
        'name'              => _x( 'Business Categories', 'taxonomy general name', 'local-commerce' ),
        'singular_name'     => _x( 'Business Category', 'taxonomy singular name', 'local-commerce' ),
        'search_items'      => __( 'Search Categories', 'local-commerce' ),
        'all_items'         => __( 'All Categories', 'local-commerce' ),
        'parent_item'       => __( 'Parent Category', 'local-commerce' ),
        'parent_item_colon' => __( 'Parent Category:', 'local-commerce' ),
        'edit_item'         => __( 'Edit Category', 'local-commerce' ),
        'update_item'       => __( 'Update Category', 'local-commerce' ),
        'add_new_item'      => __( 'Add New Category', 'local-commerce' ),
        'new_item_name'     => __( 'New Category Name', 'local-commerce' ),
        'menu_name'         => __( 'Categories', 'local-commerce' ),
    ];
    $args = [
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'business-category'],
    ];
    register_taxonomy( 'business_category', ['local_business'], $args );
}
add_action( 'init', 'lce_register_business_taxonomy', 0 );


// =============================================================================
// 2. CUSTOM META BOXES
// =============================================================================
function lce_add_meta_boxes() {
    add_meta_box( 'lce_business_details', __('Business Details', 'local-commerce'), 'lce_meta_box_callback', 'local_business', 'normal', 'high' );
    add_meta_box( 'lce_business_gallery', __('Business Photo Gallery', 'local-commerce'), 'lce_gallery_meta_box_callback', 'local_business', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'lce_add_meta_boxes' );

function lce_meta_box_callback( $post ) {
    wp_nonce_field( 'lce_save_meta_data', 'lce_meta_box_nonce' );
    $address      = get_post_meta( $post->ID, '_business_address', true );
    $phone        = get_post_meta( $post->ID, '_business_phone', true );
    $website      = get_post_meta( $post->ID, '_business_website', true );
    $hours        = get_post_meta( $post->ID, '_business_hours', true );
    $doordash_url = get_post_meta( $post->ID, '_business_doordash_url', true );
    $latitude     = get_post_meta( $post->ID, '_business_latitude', true );
    $longitude    = get_post_meta( $post->ID, '_business_longitude', true );

    echo '<table class="form-table">
        <tr><th><label for="lce_address">' . __('Address', 'local-commerce') . '</label></th><td><input type="text" id="lce_address" name="lce_address" value="' . esc_attr( $address ) . '" class="regular-text" /></td></tr>
        <tr><th><label for="lce_phone">' . __('Phone Number', 'local-commerce') . '</label></th><td><input type="text" id="lce_phone" name="lce_phone" value="' . esc_attr( $phone ) . '" class="regular-text" /></td></tr>
        <tr><th><label for="lce_website">' . __('Website URL', 'local-commerce') . '</label></th><td><input type="url" id="lce_website" name="lce_website" value="' . esc_attr( $website ) . '" class="regular-text" placeholder="https://example.com" /></td></tr>
        <tr><th><label for="lce_hours">' . __('Hours of Operation', 'local-commerce') . '</label></th><td><input type="text" id="lce_hours" name="lce_hours" value="' . esc_attr( $hours ) . '" class="regular-text" placeholder="e.g., M-F 9am-5pm" /></td></tr>
        <tr><th><label for="lce_doordash_url">' . __('DoorDash URL', 'local-commerce') . '</label></th><td><input type="url" id="lce_doordash_url" name="lce_doordash_url" value="' . esc_attr( $doordash_url ) . '" class="regular-text" placeholder="https://doordash.com/store/..." /></td></tr>
        <tr><th><label for="lce_latitude">' . __('Latitude', 'local-commerce') . '</label></th><td><input type="text" id="lce_latitude" name="lce_latitude" value="' . esc_attr( $latitude ) . '" class="regular-text" placeholder="e.g., 35.6224" /></td></tr>
        <tr><th><label for="lce_longitude">' . __('Longitude', 'local-commerce') . '</label></th><td><input type="text" id="lce_longitude" name="lce_longitude" value="' . esc_attr( $longitude ) . '" class="regular-text" placeholder="e.g., -117.6709" /><p class="description">' . __('Enter latitude and longitude for the "Get Directions" button.', 'local-commerce') . '</p></td></tr>
    </table>';
}

function lce_gallery_meta_box_callback( $post ) {
    wp_nonce_field( 'lce_save_gallery_data', 'lce_gallery_meta_box_nonce' );
    $gallery_ids = get_post_meta( $post->ID, '_business_gallery_ids', true );
    echo '<div id="lce_gallery_container">';
    if ( $gallery_ids ) {
        $ids = explode( ',', $gallery_ids );
        foreach ( $ids as $id ) {
            echo wp_get_attachment_image( trim($id), 'thumbnail' );
        }
    }
    echo '</div>';
    echo '<input type="hidden" id="lce_gallery_ids" name="lce_gallery_ids" value="' . esc_attr( $gallery_ids ) . '">';
    echo '<button type="button" class="button" id="lce_add_gallery_button">Add or Edit Gallery</button> ';
    echo '<button type="button" class="button" id="lce_remove_gallery_button">Remove Gallery</button>';
    echo '<p class="description">Select multiple images to create a carousel on the archive page.</p>';
}

function lce_save_meta_data( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['lce_meta_box_nonce'] ) && wp_verify_nonce( $_POST['lce_meta_box_nonce'], 'lce_save_meta_data' ) ) {
        $fields = ['lce_address', 'lce_phone', 'lce_website', 'lce_hours', 'lce_doordash_url', 'lce_latitude', 'lce_longitude'];
        $url_fields = ['lce_website', 'lce_doordash_url'];
        foreach ( $fields as $field ) {
            if ( isset( $_POST[$field] ) ) {
                $value = in_array($field, $url_fields) ? esc_url_raw($_POST[$field]) : sanitize_text_field($_POST[$field]);
                update_post_meta($post_id, '_' . str_replace('lce_', 'business_', $field), $value);
            }
        }
    }

    if ( isset( $_POST['lce_gallery_meta_box_nonce'] ) && wp_verify_nonce( $_POST['lce_gallery_meta_box_nonce'], 'lce_save_gallery_data' ) ) {
        if ( isset( $_POST['lce_gallery_ids'] ) ) {
            update_post_meta( $post_id, '_business_gallery_ids', sanitize_text_field($_POST['lce_gallery_ids']) );
        } else {
            delete_post_meta( $post_id, '_business_gallery_ids' );
        }
    }
}
add_action( 'save_post', 'lce_save_meta_data' );

// =============================================================================
// 3. SETTINGS PAGE & SCRIPT ENQUEUEING
// =============================================================================
function lce_add_settings_page() { add_options_page('Local Commerce Settings','Local Commerce','manage_options','lce-settings','lce_options_page_html'); }
add_action('admin_menu', 'lce_add_settings_page');
function lce_options_page_html() { if(!current_user_can('manage_options'))return; echo'<div class="wrap"><h1>'.esc_html(get_admin_page_title()).'</h1><form action="options.php" method="post">'; settings_fields('lce_settings_group'); do_settings_sections('lce-settings'); submit_button('Save Settings'); echo'</form></div>'; }
function lce_settings_init() { register_setting('lce_settings_group','lce_options'); add_settings_section('lce_layout_section','Layout Settings',null,'lce-settings'); add_settings_field('lce_columns','Number of Columns','lce_columns_callback','lce-settings','lce_layout_section'); add_settings_field('lce_load_bootstrap','Theme Support','lce_bootstrap_callback','lce-settings','lce_layout_section'); }
add_action('admin_init','lce_settings_init');
function lce_columns_callback() { $options=get_option('lce_options'); $columns=isset($options['columns'])?$options['columns']:'3'; echo'<select name="lce_options[columns]"><option value="2" '.selected($columns,'2',false).'>2 Columns</option><option value="3" '.selected($columns,'3',false).'>3 Columns</option><option value="4" '.selected($columns,'4',false).'>4 Columns</option></select><p class="description">Select the number of business cards to display per row on large screens.</p>'; }
function lce_bootstrap_callback() { $options=get_option('lce_options'); $checked=isset($options['load_bootstrap'])?$options['load_bootstrap']:'0'; echo'<label><input type="checkbox" name="lce_options[load_bootstrap]" value="1" '.checked($checked,'1',false).' /> Load Bootstrap 5 CSS & JS</label><p class="description">Check this box ONLY if your theme does not already include Bootstrap. This can prevent design conflicts.</p>'; }
function lce_enqueue_scripts() { $options=get_option('lce_options'); if(isset($options['load_bootstrap'])&&$options['load_bootstrap']=='1'){wp_enqueue_style('bootstrap-css','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',[],'5.3.3'); wp_enqueue_script('bootstrap-js','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',['jquery'],'5.3.3',true);}}
add_action('wp_enqueue_scripts','lce_enqueue_scripts');
function lce_enqueue_admin_scripts($hook) { global $post; if(($hook=='post-new.php'||$hook=='post.php')&&isset($post->post_type)&&'local_business'===$post->post_type){wp_enqueue_media();wp_add_inline_script('jquery',"jQuery(document).ready(function($){var frame;$('#lce_add_gallery_button').on('click',function(e){e.preventDefault();if(frame){frame.open();return}frame=wp.media({title:'Select or Upload Media',button:{text:'Use this media'},multiple:'add'});frame.on('select',function(){var a=frame.state().get('selection').toArray(),b=[];$('#lce_gallery_container').empty();a.forEach(function(a){b.push(a.id);$('#lce_gallery_container').append('<img src=\"'+a.attributes.sizes.thumbnail.url+'\" />')});$('#lce_gallery_ids').val(b.join(','))});frame.open()});$('#lce_remove_gallery_button').on('click',function(e){e.preventDefault();$('#lce_gallery_container').empty();$('#lce_gallery_ids').val('')})});");}}
add_action('admin_enqueue_scripts','lce_enqueue_admin_scripts');

// =============================================================================
// 4. FRONT-END DISPLAY (UPGRADED SYNERGY GLASS UI)
// =============================================================================

function lce_force_template_for_business( $template ) {
    if ( is_singular( 'local_business' ) ) {
        $theme_template = locate_template( 'single-local-business.php' );
        if ( ! empty( $theme_template ) ) {
            return $theme_template;
        }
        $plugin_template = plugin_dir_path( __FILE__ ) . 'templates/single-local-business.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter( 'template_include', 'lce_force_template_for_business', 99 ); 

function lce_display_buttons_on_single_post( $content ) {
    if ( is_singular( 'local_business' ) && in_the_loop() && is_main_query() ) {
        $post_id      = get_the_ID();
        $doordash_url = get_post_meta($post_id, '_business_doordash_url', true);
        $latitude     = get_post_meta($post_id, '_business_latitude', true);
        $longitude    = get_post_meta($post_id, '_business_longitude', true);
        $buttons_html = '';

        if ( !empty($doordash_url) || (!empty($latitude) && !empty($longitude)) ) {
            $buttons_html .= '<div class="lce-single-buttons mt-4 pt-4 border-top" style="border-color: rgba(255,255,255,0.1) !important;"><h4>Quick Actions</h4>';
            
            if ( ! empty($doordash_url) ) {
                $buttons_html .= '<a href="'.esc_url($doordash_url).'" class="btn btn-outline-danger rounded-pill fw-bold me-2" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-motorcycle me-2"></i>Order on DoorDash</a>';
            }
            
            if ( ! empty($latitude) && ! empty($longitude) ) {
                $directions_url = sprintf('https://www.google.com/maps/search/?api=1&query=%s,%s', urlencode(trim($latitude)), urlencode(trim($longitude)));
                $buttons_html .= '<a href="'.esc_url($directions_url).'" class="btn btn-outline-info rounded-pill fw-bold text-white me-2" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-map-location-dot me-2"></i>Get Directions</a>';
            }
            $buttons_html .= '</div>';
        }
        return $content . $buttons_html;
    }
    return $content;
}
add_filter( 'the_content', 'lce_display_buttons_on_single_post' );

function lce_archive_shortcode_handler( $atts ) {
    $atts = shortcode_atts(['category' => '', 'layout' => 'contained'], $atts, 'local_business_archive');
    $options = get_option('lce_options');
    $columns = isset($options['columns']) ? intval($options['columns']) : 3;
    $col_class = 'col-lg-' . (12 / $columns);
    $container_class = ($atts['layout'] === 'full') ? 'container-fluid' : 'container';
    $args = ['post_type' => 'local_business', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC'];
    if ( ! empty( $atts['category'] ) ) {
        $args['tax_query'] = [['taxonomy' => 'business_category', 'field' => 'slug', 'terms' => sanitize_text_field( $atts['category'] )]];
    }
    $business_query = new WP_Query( $args );

    ob_start();

    static $lce_styles_injected = false;
    if ( ! $lce_styles_injected ) {
        echo '
        <style>
            :root {
                --qrq-dir-bg: rgba(15, 15, 15, 0.95);
                --qrq-dir-text: #ffffff;
                --qrq-dir-muted: #aaaaaa;
                --qrq-dir-border: rgba(255,255,255,0.1);
            }
            html[data-theme="light"], body[data-theme="light"] {
                --qrq-dir-bg: rgba(255, 255, 255, 0.95);
                --qrq-dir-text: #1a1a1a;
                --qrq-dir-muted: #666666;
                --qrq-dir-border: rgba(0,0,0,0.1);
            }
            .qrq-dir-card {
                background: var(--qrq-dir-bg) !important;
                color: var(--qrq-dir-text) !important;
                border: 1px solid var(--qrq-dir-border);
                border-radius: 16px;
                overflow: hidden;
                backdrop-filter: blur(10px);
                transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease;
            }
            .qrq-dir-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4) !important;
                border-color: rgba(0, 242, 255, 0.5); /* Info glow for local businesses */
            }
            .qrq-dir-card .card-img-top { height: 225px; object-fit: cover; width: 100%; border-bottom: 1px solid var(--qrq-dir-border); }
            .qrq-dir-card .carousel.card-img-top .carousel-item img { height: 225px; object-fit: cover; }
            .qrq-dir-card .list-group-item { background: transparent; color: var(--qrq-dir-text); border-color: var(--qrq-dir-border); font-size: 0.9rem; }
            .qrq-dir-card .card-title a { color: var(--qrq-dir-text); font-weight: 800; }
            .qrq-dir-card .card-title a:hover { color: #00f2ff; }
            
            /* --- NEW ALERT STYLES --- */
            .qrq-empty-alert {
                background: rgba(0, 242, 255, 0.1);
                border: 1px solid #00f2ff;
                color: #00f2ff;
            }
            html[data-theme="light"] .qrq-empty-alert, body[data-theme="light"] .qrq-empty-alert {
                background: rgba(0, 141, 179, 0.1);
                border-color: #008db3;
                color: #008db3;
            }
        </style>';
        $lce_styles_injected = true;
    }

    if ( $business_query->have_posts() ) {
        echo '<div class="local-business-archive ' . esc_attr($container_class) . ' mt-4"><div class="row g-4">';
        while ( $business_query->have_posts() ) {
            $business_query->the_post();
            $post_id         = get_the_ID();
            $address         = get_post_meta($post_id, '_business_address', true);
            $phone           = get_post_meta($post_id, '_business_phone', true);
            $website         = get_post_meta($post_id, '_business_website', true);
            $hours           = get_post_meta($post_id, '_business_hours', true);
            $doordash_url    = get_post_meta($post_id, '_business_doordash_url', true);
            $latitude        = get_post_meta($post_id, '_business_latitude', true);
            $longitude       = get_post_meta($post_id, '_business_longitude', true);
            $gallery_ids_str = get_post_meta($post_id, '_business_gallery_ids', true);
            ?>
            <div class="<?php echo esc_attr($col_class); ?> col-md-6 d-flex align-items-stretch">
                <div class="card h-100 shadow-lg w-100 qrq-dir-card">
                    <?php
                    $gallery_ids = [];
                    if ( ! empty( $gallery_ids_str ) ) {
                        $gallery_ids = array_filter( array_map( 'trim', explode( ',', $gallery_ids_str ) ) );
                    }

                    if ( count( $gallery_ids ) > 1 ) {
                        $carousel_id = 'carousel-' . $post_id;
                        ?>
                        <div id="<?php echo esc_attr( $carousel_id ); ?>" class="carousel slide card-img-top" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ( $gallery_ids as $index => $image_id ) :
                                    $image_url = wp_get_attachment_image_url( $image_id, 'medium_large' );
                                    if ( ! $image_url ) continue;
                                    $active_class = ( $index == 0 ) ? 'active' : '';
                                ?>
                                <div class="carousel-item <?php echo $active_class; ?>">
                                    <img src="<?php echo esc_url( $image_url ); ?>" class="d-block w-100" alt="<?php the_title_attribute(); ?> gallery image <?php echo $index + 1; ?>">
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr( $carousel_id ); ?>" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
                            <button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr( $carousel_id ); ?>" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
                        </div>
                    <?php } elseif ( count( $gallery_ids ) == 1 ) { ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php echo wp_get_attachment_image( $gallery_ids[0], 'medium_large', false, ['class' => 'card-img-top', 'alt' => get_the_title()] ); ?>
                        </a>
                    <?php } elseif ( has_post_thumbnail() ) { ?>
                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', ['class' => 'card-img-top', 'alt' => get_the_title()] ); ?></a>
                    <?php } ?>
                    <div class="card-body d-flex flex-column p-4">
                        <h4 class="card-title mb-3"><a href="<?php the_permalink(); ?>" class="text-decoration-none"><?php the_title(); ?></a></h4>
                        <div class="card-text mb-3" style="color: var(--qrq-dir-muted); font-size: 0.95rem;"><?php the_excerpt(); ?></div>
                        <ul class="list-group list-group-flush mb-4">
                            <?php if(!empty($address)):?><li class="list-group-item px-0"><i class="fa-solid fa-location-dot text-danger me-2"></i> <?php echo esc_html($address);?></li><?php endif;?>
                            <?php if(!empty($phone)):?><li class="list-group-item px-0"><i class="fa-solid fa-phone text-success me-2"></i> <?php echo esc_html($phone);?></li><?php endif;?>
                            <?php if(!empty($hours)):?><li class="list-group-item px-0"><i class="fa-regular fa-clock text-info me-2"></i> <?php echo esc_html($hours);?></li><?php endif;?>
                        </ul>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-start gap-2 flex-wrap mb-3">
                                <?php if(!empty($website)):?><a href="<?php echo esc_url($website);?>" class="btn btn-outline-secondary rounded-pill btn-sm fw-bold" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-globe me-1"></i> Website</a><?php endif;?>
                                <?php if(!empty($doordash_url)):?><a href="<?php echo esc_url($doordash_url);?>" class="btn btn-outline-danger rounded-pill btn-sm fw-bold" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-motorcycle me-1"></i> Delivery</a><?php endif;?>
                                <?php
                                if ( !empty($latitude) && !empty($longitude) ) {
                                    $directions_url = sprintf('https://www.google.com/maps/search/?api=1&query=%s,%s', urlencode(trim($latitude)), urlencode(trim($longitude)));
                                    echo '<a href="' . esc_url($directions_url) . '" class="btn btn-outline-info rounded-pill btn-sm fw-bold" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-location-arrow me-1"></i> Directions</a>';
                                }
                                ?>
                            </div>
                            <div class="d-grid">
                                <a href="<?php the_permalink();?>" class="btn btn-info rounded-pill text-dark fw-bold">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div></div>';
    } else {
        echo '<div class="alert qrq-empty-alert fw-bold"><i class="fa-solid fa-circle-info me-2"></i>No local businesses found matching your criteria.</div>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode( 'local_business_archive', 'lce_archive_shortcode_handler' );
