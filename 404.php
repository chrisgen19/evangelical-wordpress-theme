<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <section class="error-404 not-found">
            <header class="entry-header">
                <h1 class="page-title"><?php esc_html_e( 'Page Not Found', 'evangelical' ); ?></h1>
            </header>

            <div class="entry-content">
                <p><?php esc_html_e( 'It looks like nothing was found at this location. Try searching for what you need.', 'evangelical' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        </section>

    </main>
</div>

<?php get_footer(); ?>
