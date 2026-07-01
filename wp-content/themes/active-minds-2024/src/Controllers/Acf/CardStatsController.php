<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeclass CardStatsController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $variant = get_sub_field('variant');
        // Use variant to load the appropriate `card/stat-card-` template.
        $this->args['variant'] = $variant === 'cards' ? '' : $variant;

        $this->args['stats'] = get_sub_field('stats');

        array_map(function (&$stat) {
            $stat['text_color'] = $this->getTextColorClasses($stat['background_color']);
            $stat['title_color'] = $this->getTitleColorClasses($stat['background_color']);
        }, $this->args['stats']);
    }

    protected function getTextColorClasses(string $bg_color = ""): string
    {
        return match ($bg_color) {
            'bg-blue-dark' => 'text-white',
            'bg-blue-light' => 'text-blue-dark',
            default => 'text-grey',
        };
    }

    protected function getTitleColorClasses(string $bg_color = "")
    {
        return match ($bg_color) {
            'bg-blue-dark' => 'text-green-medium',
            'bg-blue-light' => 'text-blue-dark',
            default => 'text-grey',
        };
    }
}