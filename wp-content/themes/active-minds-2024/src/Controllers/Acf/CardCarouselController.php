<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse \src\Controllers\Traits\ResourceCardTrait;
use \src\CPT\ResourcePostType;
use \src\Taxonomies\ResourceHubTax;

class CardCarouselController extends ComponentControllerBase
{
    use ResourceCardTrait;

    protected static bool $has_enqueued_scripts = false;

    protected int $heading_level = 2;

    public function buildComponentArgs(): void
    {
        $heading_id = wp_unique_prefixed_id('card-carousel-heading-');
        $this->heading_level = get_sub_field('heading_level');

        // Add generic component class for carousel functionality
        $this->args['css_classes'] .= ' card-carousel';
        $this->args['component_attrs']['role'] = 'region';
        $this->args['component_attrs']['aria-roledescription'] = 'carousel';
        $this->args['component_attrs']['aria-labelledby'] = $heading_id;

        // TODO: add variants for other types of cards.
        $variant = get_sub_field('variant');
        $this->args['variant'] = $variant;

        $this->args['heading'] = [
            'id' => $heading_id,
            'level' => $this->heading_level,
            'shape' => self::getNextHeaderShape(),
        ];

        if ($variant === 'resource-card') {
            $this->buildResourceHubArgs();
        } else {
            $this->args['heading']['text'] = get_sub_field('heading_text');
            $this->args['description'] = get_sub_field('description');
        }
    }

    public function enqueueScripts(): void
    {
        wp_enqueue_script(
            'am2024-carousel',
            get_template_directory_uri() . '/assets/carousel.min.js',
            [],
            filemtime(get_template_directory() . '/assets/carousel.min.js'),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }

    protected function buildResourceHubArgs(): void
    {
        $resource_hub_slug = get_sub_field('resource_hub');
        $resource_hub_term = get_term_by('slug', $resource_hub_slug, ResourceHubTax::TAX_SLUG);

        if ($resource_hub_term) {
            // translators: %s: Resource Hub taxonomy term name, e.g. "Self-Advocacy"
            $heading_text = sprintf(__('%s Resources', 'am2024'), $resource_hub_term->name);

            $this->args['heading']['text'] = $heading_text;
            $this->args['description'] = $resource_hub_term->description;

            $post_ids = get_posts([
                'post_type' => ['post', ResourcePostType::POST_TYPE],
                'posts_per_page' => 12,
                'fields' => 'ids',
                'tax_query' => [
                    [
                        'taxonomy' => $resource_hub_term->taxonomy,
                        'field' => 'term_id',
                        'terms' => $resource_hub_term->term_id,
                    ],
                ],
            ]);

            $this->args['cards'] = array_map(
                [$this, 'mapCardFromPostId'],
                $post_ids
            );

            $this->args['link'] = [
                // translators: %s: Resource Hub taxonomy term name, e.g. "Self-Advocacy"
                'title' => sprintf(__('All %s Resources', 'am2024'), $resource_hub_term->name),
                'url' => get_term_link($resource_hub_term),
            ];
        }
    }
}
