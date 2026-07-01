<?php

extract($args);

// Entities other than posts (e.g terms) require passing the object rather than an ID.
if (isset($object) && $object) {
    $object_or_id = $object;
} else {
    $object_or_id = get_the_ID();
}

// iterate over the rows and get the component from the layout row
while (have_rows('layouts', $object_or_id)) {
    the_row();

    $component = get_component_in_page_builder_layout();

    get_component(
        slug: "base",
        name: "",
        args: [
            ...$component['args'],
            "nested_component" => $component['rendered'],
            "nested_component_name" => $component['class_name'],
        ],
    );
}
