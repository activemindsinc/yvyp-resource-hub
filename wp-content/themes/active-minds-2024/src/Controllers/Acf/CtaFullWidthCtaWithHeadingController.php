<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeclass CtaFullWidthCtaWithHeadingController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');
        $this->args['full_width'] = get_sub_field('full_width');
        if ($this->args['full_width']) {
            $this->useFullWidthContainer();
        } else {
            $this->useContentWidthContainer();
        }

        // variant-independent fields:
        $this->args['shape'] = [
            'type' =>  get_sub_field('square_shape'),
        ];

        $this->args['cta'] = [
            'link' => get_sub_field('cta'),
        ];
        $this->handleExternalLink($this->args['cta']['link']);

        $this->args['heading'] = [
            'level' => get_sub_field('heading_level'),
            'text' => get_sub_field('heading_text'),
        ];

        $this->args['content'] = [
            'content' => get_sub_field('content'),
        ];

        // variant-dependent fields:
        switch ($this->args['variant']) {
            case "blue-dark":
                $this->args['bg_color'] = 'bg-blue-dark';
                $this->args['heading']['classes'] = 'text-white';
                $this->args['content']['classes'] =  $this->getWysiwygClasses('bg-blue-dark', 'text-white');
                $this->args['cta']['color_classes'] = 'text-gray bg-green-medium hover:bg-green-dark';
                $this->args['shape']['color'] = 'text-blue-medium';
                break;

            case "blue-light":
                $this->args['bg_color'] = 'bg-blue-light';
                $this->args['heading']['classes'] = 'text-blue';
                $this->args['content']['classes'] =  $this->getWysiwygClasses('bg-blue-light', 'text-blue'); // TODO: confirm text-blue actually overrides wysywig styling
                $this->args['cta']['color_classes'] = 'text-white bg-blue-dark hover:bg-blue-medium';
                $this->args['shape']['color'] = 'text-blue-medium';
                break;

            case "green-dark":
                $this->args['bg_color'] = 'bg-green-dark';
                $this->args['heading']['classes'] = 'text-gray';
                $this->args['content']['classes'] = $this->getWysiwygClasses('bg-green-dark', 'text-gray');
                $this->args['cta']['color_classes'] = 'text-white bg-blue-dark hover:bg-blue-medium';
                $this->args['shape']['color'] = 'text-green-light';
                break;

            case "green-light":
            default:
                $this->args['bg_color'] = "bg-green-light";
                $this->args['heading']['classes'] = 'text-gray';
                $this->args['cta']['color_classes'] = 'text-white bg-blue-dark hover:bg-blue-medium';
                $this->args['content']['classes'] = $this->getWysiwygClasses('bg-green-light', 'text-gray');
                $this->args['shape']['color'] = 'text-blue-medium';
                break;
        }
    }
}