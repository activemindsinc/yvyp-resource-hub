<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeuse Timber\Timber;

class TextWysiwygController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');
        $this->args['bg_class'] = get_sub_field('bg_class');

        $this->args['heading'] = [
            'level' => get_sub_field('heading_level') ?? '2',
            'text' => get_sub_field('heading_text'),
            'color_class' => 'text-blue-dark',
        ];

        $this->args['content'] = [
            'classes' => $this->getWysiwygClasses($this->args['bg_class']),
            'content' => get_sub_field('content'),
        ];

        // Image variant.
        if ($this->args['variant'] === 'with-image') {
            $image_id = get_sub_field('image');
            $image_position = get_sub_field('image_position');
            $this->args['image'] = Timber::get_post($image_id);
            $this->args['image_container_classes'] = match ($image_position) {
                'right' => ' order-2',
                default => '',
            };
        }
    }
}
