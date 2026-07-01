<?php

namespace ActiveMinds\Controllers\Acf;

use activeclass TextHeadingAndContentSplitController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'level' => get_sub_field('heading_level') ?? '2',
            'text' => get_sub_field('heading_text'),
            'color_class' => 'text-blue-dark',
        ];

        $this->args['content'] = [
            'classes' => $this->getWysiwygClasses(),
            'content' => get_sub_field('content'),
            'lead' => get_sub_field('lead'),
        ];
    }
}
