<?php

use \src\Controllers\Pages\SearchController;

global $wp_query;

$controller = new SearchController();

get_header();

$controller->renderHeader();

?>

    <main id="main" class="container pb-container-default pt-container-default">
        <div class="grid-std">
            <div class="col-span-12 lg:col-span-10 lg:col-start-2 xl:col-span-8 xl:col-start-3">
                <div class="w-full mb-lg md:mb-xl">
                    <?php get_search_form() ?>
                </div>

                <?php if (have_posts()) : ?>
                    <div class="col-span-12 lg:col-span-10 lg:col-start-2 xl:col-span-8 xl:col-start-3">
                        <div class="typo-label flex justify-between pb-[40px] mb-[40px]">
                            <div>
                                <?php
                                    printf(
                                        esc_html(
                                            /* translators: %d: The number of search results. */
                                            _n('%d Result', '%d Results', (int) $wp_query->found_posts, 'am2024')
                                        ),
                                        (int) $wp_query->found_posts
                                    );
                                ?>
                            </div>

                            <div><?php _e('Sorted by Relevance', 'am2024'); ?></div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-10 lg:col-start-2 xl:col-span-8 xl:col-start-3">
                        <?php
                        while (have_posts()) {
                            the_post();

                            $controller->renderSearchResult(get_the_ID());
                        }

                        $controller->renderPagination();
                        ?>
                    </div>
                <?php
            else :
                ?>
                <div class="col-span-12 lg:col-span-10 lg:col-start-2 xl:col-span-8 xl:col-start-3">
                    <section class="typo-titleLG mb-xl text-center">
                        <?php _e('No results found. Please try another search.', 'am2024'); ?>
                    </section>
                </div>
                 <?php
            endif;
            ?>
        </div>
    </main>
<?php

get_footer();
