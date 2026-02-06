<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="entry-meta">
                        <span class="posted-on"><?php echo get_the_date(); ?></span>
                        <span class="byline"> by <?php the_author(); ?></span>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    $categories = get_the_category_list( ', ' );
                    if ( $categories ) {
                        printf( '<span class="cat-links">%s %s</span>', esc_html__( 'Categories:', 'evangelical' ), $categories );
                    }

                    $tags = get_the_tag_list( '', ', ' );
                    if ( $tags ) {
                        printf( '<span class="tags-links"> | %s %s</span>', esc_html__( 'Tags:', 'evangelical' ), $tags );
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

<?php get_sidebar(); ?>
<?php get_footer(); ?>
