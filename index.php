<?php get_header(); ?>

<div class="site-content">
    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <?php if ( have_posts() ) : ?>

                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <?php if ( 'post' === get_post_type() ) : ?>
                                <div class="entry-meta">
                                    <span class="posted-on"><?php echo get_the_date(); ?></span>
                                    <span class="byline"> by <?php the_author(); ?></span>
                                </div>
                            <?php endif; ?>
                        </header>

                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e( 'Read More', 'evangelical' ); ?></a>
                        </div>
                    </article>

                <?php endwhile; ?>

                <div class="pagination">
                    <?php the_posts_pagination(); ?>
                </div>

            <?php else : ?>

                <article class="no-results">
                    <header class="entry-header">
                        <h1 class="entry-title"><?php esc_html_e( 'Nothing Found', 'evangelical' ); ?></h1>
                    </header>
                    <div class="entry-content">
                        <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for.', 'evangelical' ); ?></p>
                    </div>
                </article>

            <?php endif; ?>

        </main>
    </div>
</div>

<?php get_footer(); ?>
