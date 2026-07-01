<?php

$controller = new \src\Controllers\Posts\VideoStoryController(get_the_ID());

get_header();
?>

    <main id="main">
        <?php
        the_post();

        if (post_password_required()) {
            echo get_the_password_form();
        } else {
            get_template_part('single-video-story', '-hero', [
                'am_post' => $controller->story,
                'breadcrumbs' => $controller->getBreadcrumbs(),
            ]);

            get_template_part('page-builder');
            ?>

            <section class="container grid-std text-white">
                <div class="col-span-12 lg:col-span-10 lg:col-start-2 xl:col-span-8 xl:col-start-3 text-gray">
                    <?php
                    get_component(
                        slug: 'footer/share-post',
                        name: '',
                        args: [
                            'wrapper_classes' => 'my-[48px] md:my-[80px]',
                            'heading' => 'Share this story',
                        ],
                    );
                    ?>
                </div>
            </section>

            <?php
                get_template_part(
                    slug: 'single-video-story',
                    name: '-footer',
                    args: [
                        'am_post' => $controller->story,
                        'more_stories' => $controller->getMoreStories(),
                        'resources_settings' => $controller::$settings,
                    ]
                );
        }
        ?>
    </main><!-- #main -->
<?php

get_footer();
