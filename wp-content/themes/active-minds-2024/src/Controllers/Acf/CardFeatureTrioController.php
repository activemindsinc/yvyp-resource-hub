<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class CardFeatureTrioController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        // TODO: use this for section background colors
        $this->args['variant'] = get_sub_field('variant');
        $this->args['bg_color'] = 'bg-blue-light/50';

        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['primary_card'] = get_sub_field('primary_card');

        // Feature card background image.
        $background_image_id = $this->args['primary_card']['background_image'];
        $this->args['primary_card']['background_image'] = Timber::get_post($background_image_id);

        // Primary card text color
        $this->args['primary_card']['text_color'] =
            $this->getTextColorClasses($this->args['primary_card']['background_color']);

        // Handle external links.
        $this->handleExternalLink($this->args['primary_card']['link']);

        $this->args['secondary_cards'] = get_sub_field('secondary_cards');
        array_map(function (&$card) {
            // Text color.
            $card['text_color'] =
                $this->getTextColorClasses($card['background_color']);

            // Eyebrow color.
            $card['eyebrow_classes'] =
                $this->getEyebrowClasses($card['background_color']);

            // Handle external links.
            $this->handleExternalLink($card['link']);
        }, $this->args['secondary_cards']);
    }

    protected function getTextColorClasses(string $bg_color = ""): string
    {
        return match ($bg_color) {
            'bg-blue-dark' => 'text-white',
            default => 'text-gray',
        };
    }

    protected function getEyebrowClasses(string $bg_color = ""): string
    {
        return match ($bg_color) {
            'bg-blue-dark' => 'text-green-medium',
            default => 'text-gray',
        };
    }

    public function loadContainer(): void
    {
        $this->useFullWidthContainer();
    }
}