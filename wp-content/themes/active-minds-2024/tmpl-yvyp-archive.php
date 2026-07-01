<?php

// YVYP Index
$am_term = get_queried_object();

get_header();
?>

<main id="main">
    <?php
    get_template_part('page-builder', '', ['object' => $am_term]);
    ?>
</main><!--- #main --->

<?php
get_footer();
