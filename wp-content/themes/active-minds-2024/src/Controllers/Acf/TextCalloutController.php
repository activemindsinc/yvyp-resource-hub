<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeuse Timber\Timber;

class TextCalloutController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');

        $wysiwyg_classes = 'wysiwyg lg:wysiwyg-lg wysiwyg-typoQuote lg:wysiwyg-typoQuote_lg';

        $this->args['content'] = [
            'attribution' => get_sub_field('attribution'),
            'content' => get_sub_field('content'),
            'eyebrow' => get_sub_field('eyebrow_text'),
            'title' => get_sub_field('title'),
            'wysiwyg_classes' => $wysiwyg_classes,
        ];

        // Modify wysywyg_classes for variants.
        if ($this->args['variant'] === 'question' && $this->args['content']['eyebrow']) {
            $this->args['content']['wysiwyg_classes'] = 'wysiwyg lg:wysiwyg-lg wysiwyg-typoLead lg:wysiwyg-typoLead_lg';
        } elseif ($this->args['variant'] === 'shape-bottom' && $this->args['content']['title']) {
            $this->args['content']['wysiwyg_classes'] = 'wysiwyg lg:wysiwyg-lg';
        }

        // Image for quote.
        $quote_image_id = get_sub_field('quote_image');
        if ($this->args['variant'] === 'quote' && $quote_image_id) {
            $this->args['quote_image'] = Timber::get_post($quote_image_id);
        }
    }
}
