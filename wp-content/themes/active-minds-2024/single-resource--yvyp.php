<?php

use \src\Controllers\Acf\ComponentControllerBase;
use \src\Controllers\Posts\ResourceController;

$controller = new ResourceController(get_the_ID());
ComponentControllerBase::setContainerOverride('full-width');

get_header();
?>

    <main id="main">
        <?php
        the_post();

        if (post_password_required()) {
            echo get_the_password_form();
        } else {
            get_template_part('single-resource--yvyp', 'hero', [
                'am_post' => $controller->resource,
                'breadcrumbs' => $controller->getBreadcrumbs(),
            ]);

            ?>
                <div class="container grid-std relative" id="resource-content">
                    <?php
                    get_template_part(
                            slug: 'single-resource--yvyp',
                            name: 'sidebar',
                            args: [
                                    'am_post' => $controller->resource,
                            ]
                    );
                    ?>

                    <div id="pb-content" class="col-span-12 lg:col-span-8 mt-[80px] relative order-last lg:order-first">
                        <?php
                        get_template_part('page-builder');

                        echo "<hr class='bg-green-medium h-[1px] mb-[32px] md:mb-[80px] border-0'>";

                        if ($controller->resource->meta('show_action')) {
                            ?>
                            <h2 class="typo-titleXL text-gray-dark mb-[32px]" id="take-action"><?=$controller->getActionHeading()?></h2>
                            <?php
                            get_component(
                                    slug: 'card/resource-action-card',
                                    name: '',
                                    args: [
                                            'card' => [
                                                    'show_action_link' => false,
                                                    'link' => '',
                                                    'primary_rh_term' => '',
                                                    'meta' => $controller->resource->meta,
                                            ],
                                    ]
                            );
                        }

                        get_component(
                                slug: 'footer/share-post',
                                name: '',
                                args: [
                                        'wrapper_classes' => 'my-[32px] md:my-[80px]',
                                        'heading' => 'Share this resource',
                                ],
                        );

                        get_template_part(
                                slug: 'single-post',
                                name: '-tags',
                                args: [
                                        'am_post' => $controller->resource,
                                        'use_container' => false,
                                ]
                        );

                        ?>
                    </div>
                </div>


            <?php
            get_template_part('single-resource--yvyp', 'footer', [
                    'am_post' => $controller->resource,
                    'related_resources' => $controller->getRelatedResources(),
                    'resources_settings' => $controller::$settings,
            ]);
            ?>
            <?php
        }
        ?>
    </main><!-- #main -->
<?php

get_footer();
