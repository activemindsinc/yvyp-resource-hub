<?php

namespace active-minds-2024\src\Controllers\Acf;


use activeuse Timber\Timber;


class HeaderImageWithTextOffsetController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');

        $this->args['image'] = Timber::get_post(get_sub_field('image'));

        $this->args['heading'] = [
            'level' => get_sub_field('heading_level'),
            'text' => get_sub_field('heading_text'),
        ];

        $this->args['content'] = [
            'eyebrow' => get_sub_field('eyebrow_text'),
            'content' => get_sub_field('content'),
            'attribution' => get_sub_field('attribution'),
        ];
    }
}