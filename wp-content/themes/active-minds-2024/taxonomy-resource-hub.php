<?php
$am_term = get_queried_object();

// Top level Resource Hub terms represent hubs.
// the YVYP resource hub is handled separately as it has a custom controller with separate header/footer/etc than other tax hubs, hence
// taxonomy-resource-hub-13.php
if ($am_term->parent === 0) :
    get_header();
    ?>    

    <main id="main">
        <?php
        get_template_part('page-builder', '', ['object' => $am_term]);
        ?>
    </main><!--- #main --->

    <?php
    get_footer();

else :
    // you can route further from here, or see `ActiveMinds/Controllers/Routers/ResourceTemplateRouter.php` for more advanced logic
    require_once(get_stylesheet_directory() . '/archive.php');
endif;
