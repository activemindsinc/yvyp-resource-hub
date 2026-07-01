<?php

$search_form_id = wp_unique_prefixed_id('search-form-');

?>
<form class="m-0" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <?php get_component('../molecules/forms/search', '', [
        'search' => [
            'id' => $search_form_id,
            'name' => 's',
            'value' => get_search_query(),
        ],
    ]); ?>
</form>
