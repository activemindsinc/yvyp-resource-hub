<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class CardSimpleGridController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $variant = get_sub_field('variant');
        $this->args['variant'] = $variant;

        $heading_text = get_sub_field('heading_text');
        $heading_level = get_sub_field('heading_level');

        $this->args['heading'] = [
            'text' => $heading_text,
            'level' => $heading_level,
        ];

        // Card headings use one level deeper than section heading, if set.
        // Otherwise use the specified option.
        $card_heading_level =
            $heading_text && $heading_level ?
                (int) $heading_level + 1 :
                get_sub_field('card_heading_level');

        $this->args['content'] = get_sub_field('content');

        $show_read_more = get_sub_field('show_read_more');
        $this->args['cards'] = get_sub_field('cards');
        array_walk(
            $this->args['cards'],
            function (&$card) use ($card_heading_level, $show_read_more, $variant) {
                $card['variant'] = $variant;

                $bg_color = $card['bg_color'];
                $card['bg_class'] = match ($bg_color) {
                    'bg-white',
                    'bg-green-light/50',
                    'bg-blue-light/50' => "$bg_color py-sm px-sm md:py-lg md:px-lg rounded-sm",
                    default => $bg_color,
                };

                $card['btn_color_classes'] = match ($bg_color) {
                    'bg-green-light/50' => 'bg-transparent text-gray border-gray border-[2px] hover:border-black',
                    default => 'bg-transparent text-blue-dark border-blue-dark border-[2px] hover:border-blue-light',
                };

                // Card images.
                $image_id = $card['image'];
                if ($variant === 'img-rect' && $image_id) {
                    $card['image'] = [
                        'image' => Timber::get_post($image_id),
                        'shape' => 'rect',
                    ];
                }

                // Card shapes.
                if ($variant === 'shape') {
                    $card['shape'] = [
                        'color' => 'text-blue-medium',
                        'side' => 'left',
                        'type' => $card['shape']['square_shape'],
                    ];
                }

                $card['heading'] = [
                    'text' => $card['title'],
                    'level' => $card_heading_level,
                ];

                $content = $card['content'];
                if ($content) {
                    $card['content'] = [
                        'classes' => $this->getWysiwygClasses($bg_color),
                        'content' => $content,
                        'show_read_more' => $show_read_more,
                    ];
                }

                $card['is_linked'] = isset($card['link']['url']) && $card['link']['url'];
                // Handle external links.
                if (is_array($card['link'])) {
                    $this->handleExternalLink($card['link']);
                }
            }
        );
    }
}
