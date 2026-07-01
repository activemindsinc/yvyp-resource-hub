<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class ImageRowController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'level' => get_sub_field('heading_level') ?? '2',
            'text' => get_sub_field('heading_text'),
        ];

        $image_size = get_sub_field('image_size');

        $this->args['item_classes'] = match ($image_size) {
            'xl' => 'flex-[1_1_100%] sm:flex-[0_1_calc((100%/2)-16px)] md:flex-[0_1_calc((100%/3)-32px)]',
            'lg' => 'flex-[1_1_auto] sm:flex-[0_1_calc((100%/3)-16px)] md:flex-[0_1_calc((100%/4)-30px)]',
            'md' => 'flex-[1_1_calc((100%/2)-16px)] sm:flex-[0_1_calc((100%/3)-16px)] md:flex-[0_1_calc((100%/5)-32px)]',
            default => 'flex-[1_1_calc((100%/2)-16px)] sm:flex-[0_1_calc((100%/4)-18px)] md:flex-[0_1_calc((100%/6)-34px)]',
        };

        $this->args['wp_img_size'] = match ($image_size) {
            'xl' => 'sq-md',
            default => 'sq-sm',
        };

        $this->args['images'] = get_sub_field('images');
        array_map(function (&$item) {
            $item['image'] = Timber::get_post($item['image']);

            // Handle external links.
            if (is_array($item['link'])) {
                $this->handleExternalLink($item['link']);
            }
        }, $this->args['images']);
    }
}
