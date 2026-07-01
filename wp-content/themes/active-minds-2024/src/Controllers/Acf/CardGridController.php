<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class CardGridController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');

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

        $row_size = (int) get_sub_field('row_size');
        $this->args['card_container_classes'] = match ($row_size) {
            3 => ' flex-[1_1_calc((100%/2)-1em)] lg:flex-[1_1_calc((100%/3)-1em)]',
            default => ' flex-[1_1_calc((100%/2)-1em)] sm:flex-[1_1_calc((100%/2)-1em)]',
        };

        $this->args['content'] = get_sub_field('content');
        $this->args['wysiwyg_classes'] = $this->getWysiwygClasses();

        $this->args['cards'] = get_sub_field('cards');
        array_walk($this->args['cards'], function (&$card) use ($card_heading_level) {
            $bg_color = $card['bg_color'];
            $card['bg_classes'] = $bg_color;
            $card['color_classes'] = match ($bg_color) {
                'bg-blue-dark' => 'text-white',
                default => 'text-grey',
            };

            $eyebrow_text = $card['eyebrow_text'];
            if ($eyebrow_text) {
                $card['eyebrow'] = $eyebrow_text;
                $card['eyebrow_classes'] = match ($bg_color) {
                    'bg-blue-light' => 'bg-blue-medium text-white',
                    'bg-green-light' => 'bg-green-dark text-grey',
                    default => 'bg-green-light text-grey',
                };
            }

            $card['heading'] = [
                'level' => $card_heading_level,
                'text' => $card['title'],
            ];

            // Card images.
            $image_id = $card['image'];
            if ($image_id) {
                $card['image'] = Timber::get_post($image_id);
            }

            // Handle external links.
            if (is_array($card['link'])) {
                $this->handleExternalLink($card['link']);
            }
        });
    }
}
