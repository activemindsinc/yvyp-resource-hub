<?php

use \src\Controllers\Posts\ResourceController;

$controller = new ResourceController(get_the_ID());
$am_post = Timber::get_post($controller->resource);

get_header();
?>

    <main id="main">
        <?php
        the_post();

        if (post_password_required()) {
            echo get_the_password_form();
        } else {
            get_template_part('single-resource', '-hero', [
                'am_post' => $controller->resource,
                'breadcrumbs' => $controller->getBreadcrumbs(),
            ]);
            get_template_part('page-builder');
            get_template_part('single-resource', '-footer', [
                    'am_post' => $controller->resource,
                    'related_resources' => $controller->getRelatedResources(),
                    'resources_settings' => $controller::$settings,
            ]);
        }
        ?>
    </main><!-- #main -->
<?php

get_footer();
