<?php
/**
 * The template for displaying all single "Local Business" posts.
 *
 * This template is designed to be full-width and does not call get_sidebar().
 * It applies the QRQ Synergy Glass UI for a seamless immersive experience.
 *
 * @package Local_Commerce_Essentials
 */

get_header();
?>

<style>
    /* LIGHT/DARK ADAPTIVE VARIABLES FOR SINGLE TEMPLATE */
    :root {
        --qrq-single-bg: rgba(15, 15, 15, 0.95);
        --qrq-single-text: #ffffff;
        --qrq-single-muted: #aaaaaa;
        --qrq-single-border: rgba(255,255,255,0.1);
        --qrq-single-primary: #00f2ff; /* Cyan for local businesses */
    }
    html[data-theme="light"], body[data-theme="light"] {
        --qrq-single-bg: rgba(255, 255, 255, 0.95);
        --qrq-single-text: #1a1a1a;
        --qrq-single-muted: #666666;
        --qrq-single-border: rgba(0,0,0,0.1);
        --qrq-single-primary: #008db3;
    }

    /* Forceful CSS to ensure a full-width layout */
    .qrq-single-wrapper.content-area {
        width: 100% !important;
        max-width: 1140px;
        float: none;
        margin: 0 auto;
        padding: 4rem 1.5rem;
    }

    .qrq-glass-article {
        background: var(--qrq-single-bg);
        color: var(--qrq-single-text);
        border: 1px solid var(--qrq-single-border);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
        transition: background 0.4s ease, color 0.4s ease;
    }

    .qrq-glass-article .entry-title {
        font-weight: 900;
        color: var(--qrq-single-text);
        margin-bottom: 1.5rem;
        font-size: 2.5rem;
    }

    .qrq-glass-article .post-thumbnail img {
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 2.5rem;
        border: 1px solid var(--qrq-single-border);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background: rgba(0,0,0,0.2);
    }

    .qrq-glass-article .entry-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--qrq-single-muted);
    }

    .qrq-business-info {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid var(--qrq-single-border);
        border-radius: 16px;
        padding: 2rem;
        margin-top: 3rem;
    }
    
    html[data-theme="light"] .qrq-business-info {
        background: rgba(0, 0, 0, 0.03);
    }

    .qrq-business-info h4 {
        color: var(--qrq-single-primary);
        font-weight: 800;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--qrq-single-border);
        padding-bottom: 1rem;
    }

    .qrq-business-info ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .qrq-business-info li {
        padding: 1rem 0;
        border-bottom: 1px dashed var(--qrq-single-border);
        color: var(--qrq-single-text);
        display: flex;
        align-items: center;
    }

    .qrq-business-info li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .qrq-business-info li i {
        color: var(--qrq-single-primary);
        font-size: 1.2rem;
        margin-right: 15px;
        width: 25px;
        text-align: center;
    }

    .qrq-business-info a {
        color: var(--qrq-single-primary);
        text-decoration: none;
        font-weight: bold;
    }
    .qrq-business-info a:hover {
        filter: brightness(1.2);
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .qrq-glass-article { padding: 1.5rem; }
        .qrq-glass-article .entry-title { font-size: 2rem; }
        .qrq-business-info { padding: 1.5rem; }
    }
</style>

<div id="primary" class="content-area qrq-single-wrapper">
    <main id="main" class="site-main">

        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('qrq-glass-article'); ?>>
                <header class="entry-header text-center">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php 
                        $thumbnail_id = get_post_thumbnail_id();
                        if (get_post_mime_type($thumbnail_id) === 'image/svg+xml') {
                            echo '<img src="' . esc_url(wp_get_attachment_url($thumbnail_id)) . '" alt="' . esc_attr(get_the_title()) . '" style="object-fit: contain; padding: 2rem;">';
                        } else {
                            the_post_thumbnail( 'full' ); 
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    // Display the post content. The "Quick Actions" buttons 
                    // will automatically be appended here by the filter in local-commerce-plugin.php
                    the_content();

                    $post_id      = get_the_ID();
                    $address      = get_post_meta($post_id, '_business_address', true);
                    $phone        = get_post_meta($post_id, '_business_phone', true);
                    $hours        = get_post_meta($post_id, '_business_hours', true);
                    $website      = get_post_meta($post_id, '_business_website', true);
                    $doordash_url = get_post_meta($post_id, '_business_doordash_url', true);
                    ?>
                    
                    <div class="qrq-business-info">
                        <h4><i class="fa-solid fa-briefcase me-2"></i> Business Information</h4>
                        <ul>
                            <?php if ( ! empty( $address ) ) : ?>
                                <li><i class="fa-solid fa-location-dot text-danger"></i> <span><strong>Address:</strong> <?php echo esc_html( $address ); ?></span></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $phone ) ) : ?>
                                <li><i class="fa-solid fa-phone text-success"></i> <span><strong>Phone:</strong> <?php echo esc_html( $phone ); ?></span></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $hours ) ) : ?>
                                <li><i class="fa-regular fa-clock text-info"></i> <span><strong>Hours:</strong> <?php echo esc_html( $hours ); ?></span></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $website ) ) : ?>
                                <li><i class="fa-solid fa-globe text-primary"></i> <span><strong>Website:</strong> <a href="<?php echo esc_url( $website ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $website ); ?></a></span></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $doordash_url ) ) : ?>
                                <li><i class="fa-solid fa-motorcycle text-danger"></i> <span><strong>Delivery:</strong> <a href="<?php echo esc_url( $doordash_url ); ?>" class="text-danger" target="_blank" rel="noopener noreferrer">Order via DoorDash</a></span></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <?php
                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'local-commerce' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </article>

        <?php endwhile; ?>

    </main>
</div>

<?php get_footer(); ?>
