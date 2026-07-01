<?php

namespace active-minds-2024\src\Models;

use activeuse \src\Taxonomies\ResourceHubTax;
use WP_Error;
use WP_Term;

class Resource extends Post
{

    protected static $header_backgrounds = [
        'shapes' => [
            'grid',
            'dots',
            'waves',
            'lines'
        ],
        'colors' => [
            'bg-blue-light'
        ],
    ];

    /**
     * Gets the Yoast SEO primary term.
     *
     * For the Resource Hub tax, this term should be a child, since the top level terms
     * represent Resource Hubs.
     *
     * @param string $taxonomy
     * @return \WP_Term|null
     */
    public function primary_term(string $taxonomy = ResourceHubTax::TAX_SLUG): WP_Term|null
    {
        $term_id = yoast_get_primary_term_id($taxonomy, $this->ID);

        if ($term_id) {
            $term = get_term($term_id, $taxonomy);

            if ($term instanceof WP_Error) {
                return null;
            }
            if (is_array($term)) {
                return null;
            }
            return $term;
        }

        return null;
    }

    public function primary_term_hierarchy(string $taxonomy = ResourceHubTax::TAX_SLUG): ?array
    {
        // Primary term should be a subcategory with the final parent as the resource hub.
        $primary_term = $this->primary_term($taxonomy);

        if (!$primary_term) {
            return null;
        }

        $term_hierarchy = [];
        $next_term = $primary_term;

        while ($next_term) {
            $term_hierarchy[] = $next_term;
            $next_term = get_term_by('term_taxonomy_id', $next_term->parent, $taxonomy);
        }

        return array_reverse($term_hierarchy);
    }

    public function getRandomHeaderBackground(): array
    {
        $shape_modulo = count(self::$header_backgrounds['shapes']);
        $color_modulo = count(self::$header_backgrounds['colors']);
        $idx = random_int(0, $shape_modulo);

        $shape = self::$header_backgrounds['shapes'][$idx % $shape_modulo];
        return [
            'image_url' => get_theme_file_uri("img/patterns/$shape.png"),
            'color' => self::$header_backgrounds['colors'][$idx % $color_modulo],
        ];
    }


    public function hasAction(): bool
    {
        return $this->meta('show_action');
    }

    public function getDownloads(): array|null|string
    {
        return $this->meta('downloads');
    }
}
