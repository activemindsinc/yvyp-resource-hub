<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeclass TextInlineHighlightController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['content'] = [
            'classes' => 'typo-titleLG text-blue-dark leading-[160%]',
            // Text content is hightlighted using an acf hook in Theme.php
            'content' => get_sub_field('content'),
        ];
    }
}
