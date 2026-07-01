<?php

// This should come before any core theme logic, debug functions above are an exception (but these should be moved to a plugin, probably)
require_once __DIR__ . '/vendor/autoload.php';

//__debug_log_memory_usage("functions.php.__after_autoload");

// Disable separate loading of default global styles. Conflicts with Tailwindcss build process.
// TODO: Investigate benefits and process for migrating some Tailwind definitions to theme.json, including overwriting conflicting styles
add_action(
    'after_setup_theme',
    function () {
        add_filter('should_load_separate_core_block_assets', '__return_false');
    }
);

// Boot the theme
\src\Theme::init();

// quick helper theme functions that we do not want namespaced
/**
 * Get the path to the component
 * @param string|null $component the component name without the file extension and without the trailing or leading slash
 * @return string the path to the component
 */
function get_components_path(?string $component): string
{
    return get_template_directory() . "/components/modules/{$component}";
}


/**
 * Wrapper around get_template_part
 * Renders a component
 *
 * @param string|null $slug the relative component path, like 'buttons/btn'
 * @param string|null $name the component variant, like 'outline' (for buttons/btn-outline.php)
 * @param array|null $args any variables to pass to the component
 */
function get_component(?string $slug, ?string $name = null, ?array $args = null): void
{
    // favor twig over php templates
    $path = $name ? get_components_path("{$slug}-{$name}") : get_components_path($slug);
    $path .= ".twig";
    // allow fallback to behave like the built-in WP template tool
    if (!file_exists($path) && $name) {
        $path = get_components_path($slug) . ".twig";
    }
    if (!file_exists($path)) {
        $err = "Failed to locate component: {$path}";
        if (WP_DEBUG && WP_DEBUG_DISPLAY) {
            echo "<h1 class='bg-green-light text-black py-1 px-2 mb-1'>$err</h1>";
        }
        error_log($err);
    } elseif (Timber::render($path, $args) === false) {
        $err = "Failed to render component: {$path}";
        if (WP_DEBUG && WP_DEBUG_DISPLAY) {
            echo "<h1 class='bg-green-light text-black py-1 px-2 mb-1'>>$err</h1>";
        }
        error_log($err);
    }

//    else {
//        $err = "Found component: {$path}";
//        echo "<h1 class='text-orange'>$err</h1>";
//    }
}

function get_post_by_template(string $template_filename): false|WP_Post
{
    $pages = get_posts([
        'post_type'  => 'page',
        'meta_key'   => '_wp_page_template',
        'meta_value' => $template_filename,
    ]);

    return $pages[0] ?? false;
}

/**
 * Determines if a link is external so we can show an external icon
 * @param string      $link_url the link to check
 * @param string|null $domain the domain to check against. Defaults to get_site_url()
 * @return bool
 */
function is_link_external(string $link_url, ?string $domain = null): bool
{
    $domain = $domain ?? get_site_url();
    $link_url = str_replace(search:"http:", replace: '', subject: $link_url);
    $link_url = str_replace(search:"https:", replace: '', subject: $link_url);
    $link_url = str_replace(search:"//", replace: '', subject: $link_url);
    $domain = str_replace(search:"http:", replace: '', subject: $domain);
    $domain = str_replace(search:"https:", replace: '', subject: $domain);
    $domain = str_replace(search:"//", replace: '', subject: $domain);
    // force 3rd-party URLs to new target and show external URL icon
    return !str_starts_with(strtolower($link_url), strtolower($domain));
}


/**
 * Gets the component within the page builder layout using the flexible content field.
 *
 * Must be called within a `have_rows` loop after setting `the_row()`.
 *
 * @return array|false component data when component controller is found, otherwise false.
 */
function get_component_in_page_builder_layout(): array|false
{
    $layout = get_row_layout();
    $layout_parts = explode("__", $layout);
    $layout_group = $layout_parts[0];
    $layout_parts = explode("_", $layout_parts[1] ?? "");
    $slug = implode("-", $layout_parts);
    $controller_name = ucfirst($layout_group) . implode("", array_map('ucfirst', $layout_parts));
    $controller_class = "ActiveMinds\\Controllers\\Acf\\{$controller_name}Controller";
    $variant = get_sub_field('variant', false) ?? "";

    if (!class_exists($controller_class)) {
        $err = "Controller not found for layout $slug with class $controller_class";
        if (WP_DEBUG && WP_DEBUG_DISPLAY) {
            echo "<h1 class='bg-green-light text-gray py-1 px-2 mb-1'>$err</h1>";
        }
        error_log($err);

        return false;
    }

    /**
     * @var \src\Controllers\Acf\ComponentControllerBase $controller
     */
    $controller = new $controller_class(
        layout: $layout,
        object_id: get_the_ID(),
        apply_formatting: true,
        row_idx: get_row_index(),
    );
    $args = $controller->getArgs();

    ob_start();
    get_component(
        slug: "{$layout_group}/{$slug}", // eg: "heroes/hero",
        name: $variant, // eg: "homepage",
        args: $args,
    );
    $rendered = ob_get_clean();

    return [
        'args' => $args,
        'class_name' => $variant ? "$layout_group-$slug-$variant" : "$layout_group-$slug",
        'rendered' => $rendered,
    ];
}
