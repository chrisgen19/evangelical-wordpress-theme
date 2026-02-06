<?php get_header(); ?>

<?php
// Hero: Get the latest sticky post, or fall back to latest post
$hero_args = array(
    'posts_per_page'      => 1,
    'post__in'            => get_option( 'sticky_posts' ),
    'ignore_sticky_posts' => 1,
);
$hero_query = new WP_Query( $hero_args );

// If no sticky posts, get the latest post
if ( ! $hero_query->have_posts() ) {
    $hero_query = new WP_Query( array( 'posts_per_page' => 1 ) );
}
?>

<section class="hero">
    <div class="container">
        <div class="hero-grid">

            <?php if ( $hero_query->have_posts() ) : $hero_query->the_post(); ?>
                <article class="hero-card-lg">
                    <div class="hero-image-container">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'large' ); ?>
                        <?php else : ?>
                            <div class="ph ph-hero">Featured Image</div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) : ?>
                            <span class="tag"><?php echo esc_html( $categories[0]->name ); ?></span>
                        <?php endif; ?>

                        <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
                        <div style="margin-top: 20px;" class="meta">
                            <span><?php printf( esc_html__( 'By %s', 'evangelical' ), get_the_author() ); ?></span>
                            <span class="meta-sep"></span>
                            <span><?php echo evangelical_reading_time(); ?></span>
                        </div>
                    </div>
                </article>
            <?php wp_reset_postdata(); endif; ?>

            <div class="sidebar-list">
                <div class="sidebar-header"><?php esc_html_e( 'Trending Discussions', 'evangelical' ); ?></div>

                <?php
                $trending_args = array(
                    'posts_per_page' => 5,
                    'offset'         => 1,
                    'post__not_in'   => get_option( 'sticky_posts' ),
                );
                $trending_query = new WP_Query( $trending_args );

                while ( $trending_query->have_posts() ) : $trending_query->the_post();
                ?>
                    <article class="sidebar-card">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) : ?>
                            <span class="tag" style="background:transparent; padding:0; color:#888; margin-bottom:4px;"><?php echo esc_html( $categories[0]->name ); ?></span>
                        <?php endif; ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="meta"><?php echo get_the_date( 'M j' ); ?> &bull; <?php echo evangelical_reading_time(); ?></div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

        </div>
    </div>
</section>

<?php
// Featured Grid: 3 recent posts
$featured_args = array(
    'posts_per_page' => 3,
    'offset'         => 6,
);
$featured_query = new WP_Query( $featured_args );
?>

<section class="section-spacing">
    <div class="container">
        <div class="section-header">
            <h2 class="h-section"><?php esc_html_e( 'Christian Living', 'evangelical' ); ?></h2>
            <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="link-arrow">
                <?php esc_html_e( 'Browse All Topics', 'evangelical' ); ?> <span style="font-size:1.2em;">&rarr;</span>
            </a>
        </div>

        <div class="grid-3">
            <?php
            $ph_classes = array( 'ph-1', 'ph-2', 'ph-3' );
            $i = 0;
            while ( $featured_query->have_posts() ) : $featured_query->the_post();
            ?>
                <article class="card">
                    <div class="card-img">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium_large' ); ?>
                        <?php else : ?>
                            <div class="ph <?php echo esc_attr( $ph_classes[ $i % 3 ] ); ?>"></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) : ?>
                            <span class="tag"><?php echo esc_html( $categories[0]->name ); ?></span>
                        <?php endif; ?>
                        <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p class="card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
                        <div class="meta"><?php printf( esc_html__( 'By %s', 'evangelical' ), get_the_author() ); ?></div>
                    </div>
                </article>
            <?php $i++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<section class="scripture-section">
    <div class="container">
        <p class="verse-text">&ldquo;For I am not ashamed of the gospel, for it is the power of God for salvation to everyone who believes.&rdquo;</p>
        <div class="verse-ref">&mdash; Romans 1:16</div>
    </div>
</section>

<?php
// Deep Dives: 2 posts
$deep_args = array(
    'posts_per_page' => 2,
    'offset'         => 9,
);
$deep_query = new WP_Query( $deep_args );
?>

<section class="section-spacing">
    <div class="container">
        <div class="section-header">
            <h2 class="h-section"><?php esc_html_e( 'Deep Dives', 'evangelical' ); ?></h2>
        </div>

        <div class="editor-list">
            <?php
            $ph_idx = 0;
            $ph_set = array( 'ph-1', 'ph-3' );
            while ( $deep_query->have_posts() ) : $deep_query->the_post();
            ?>
                <article class="editor-item">
                    <div class="editor-thumb">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium_large' ); ?>
                        <?php else : ?>
                            <div class="ph <?php echo esc_attr( $ph_set[ $ph_idx % 2 ] ); ?>"></div>
                        <?php endif; ?>
                    </div>
                    <div class="editor-content">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) : ?>
                            <span class="tag"><?php echo esc_html( $categories[0]->name ); ?></span>
                        <?php endif; ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
                        <div class="meta">
                            <?php printf( esc_html__( 'By %s', 'evangelical' ), get_the_author() ); ?>
                            &bull; <?php echo evangelical_reading_time(); ?>
                        </div>
                    </div>
                </article>
            <?php $ph_idx++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<section class="newsletter-section">
    <div class="container">
        <h3><?php esc_html_e( 'Gospel-Centered Content, Weekly.', 'evangelical' ); ?></h3>
        <p><?php esc_html_e( 'Join subscribers receiving theological essays and ministry resources.', 'evangelical' ); ?></p>
        <form class="input-group" onsubmit="return false;">
            <input type="email" placeholder="<?php esc_attr_e( 'Your email address', 'evangelical' ); ?>">
            <button type="submit"><?php esc_html_e( 'Subscribe', 'evangelical' ); ?></button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
