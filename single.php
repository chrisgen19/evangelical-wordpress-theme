<?php get_header(); ?>

<div class="site-content">
    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <?php while ( have_posts() ) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) : ?>
                            <span class="tag"><?php echo esc_html( $categories[0]->name ); ?></span>
                        <?php endif; ?>

                        <h1 class="entry-title"><?php the_title(); ?></h1>

                        <div class="entry-meta meta">
                            <span><?php printf( esc_html__( 'By %s', 'evangelical' ), get_the_author() ); ?></span>
                            <span class="meta-sep"></span>
                            <span><?php echo get_the_date(); ?></span>
                            <span class="meta-sep"></span>
                            <span><?php echo evangelical_reading_time(); ?></span>
                        </div>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="hero-image-container" style="margin-bottom: 40px;">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <footer class="entry-footer">
                        <?php
                        $tags = get_the_tag_list( '', ', ' );
                        if ( $tags ) {
                            printf( '<span class="tags-links">%s %s</span>', esc_html__( 'Tags:', 'evangelical' ), $tags );
                        }
                        ?>
                    </footer>

                    <?php
                    the_post_navigation( array(
                        'prev_text' => '&larr; %title',
                        'next_text' => '%title &rarr;',
                    ) );
                    ?>

                    <?php
                    if ( comments_open() || get_comments_number() ) {
                        comments_template();
                    }
                    ?>
                </article>

            <?php endwhile; ?>

        </main>
    </div>
</div>

<?php get_footer(); ?>
