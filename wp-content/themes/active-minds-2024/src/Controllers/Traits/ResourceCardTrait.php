<?php

namespace active-minds-2024\src\Controllers\Traits;

use \src\Taxonomies\TopicTax;
use \src\Taxonomies\TypeTax;

trait ResourceCardTrait
{
    public static array $header_shapes = ['underline', 'squiggle-1', 'dots'];

    public static array $card_backgrounds = [
        'shapes' => ['grid', 'dots', 'waves', 'lines'],
        'colors' => ['bg-green-medium', 'bg-blue-medium', 'bg-green-dark', 'bg-blue-dark'],
    ];

    public static array $type_icons = ['article', 'document', 'event', 'pdf', 'podcast', 'video'];

    protected function mapCardFromPostId(string|int|\WP_Post $object_or_object_id): array
    {
        $post = \Timber\Timber::get_post($object_or_object_id);
        $topic = $post->primary_term(TopicTax::TAX_SLUG);
        $types = wp_get_post_terms($post->id, TypeTax::TAX_SLUG, ['fields' => 'slugs']);
        $icons = array_filter($types, function ($slug) {
            return in_array($slug, self::$type_icons, true);
        });

        // Add a small margin to prevent focus outline from clipping
        $card_classes = 'm-[2px]';

        // Use patterned background image if no featured image, rather than the default
        // returned by $post->image()
        if ($post->thumbnail_id()) {
            $background = [
                'classes' => 'opacity-75',
                'image' => $post->image(),
            ];
            $card_classes .= ' bg-blue-dark';
        } else {
            $next_bg = $this->getNextBackground();

            $background = [
                'classes' => 'opacity-25',
                'image_url' => $next_bg['image_url'],
            ];
            $card_classes .= " {$next_bg['color']}";
        }

        $terms = $topic ? [$topic->name] : [];

        return [
            'background' => $background,
            'classes' => $card_classes,
            'description' => $post->excerpt(['read_more' => false]),
            'heading_id' => wp_unique_prefixed_id('card-carousel-slide-heading-'),
            'heading_level' => !empty($this->heading_level) ? $this->heading_level + 1 : 2,
            'icons' => $icons,
            'terms' => $terms,
            'title' => $post->title(),
            'url' => $post->link(),
        ];
    }

    protected static function getNextBackground(): array
    {
        static $idx = 0;
        $shape_modulo = count(self::$card_backgrounds['shapes']);
        $color_modulo = count(self::$card_backgrounds['colors']);

        $shape = self::$card_backgrounds['shapes'][$idx % $shape_modulo];
        return [
            'image_url' => get_theme_file_uri("img/patterns/$shape.png"),
            'color' => self::$card_backgrounds['colors'][$idx++ % $color_modulo],
        ];
    }

    protected static function getNextHeaderShape(): string
    {
        static $shape_idx = 0;
        $modulo = count(self::$header_shapes);

        return self::$header_shapes[$shape_idx++ % $modulo];
    }
}
