<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeclass TextAccordionController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');
        $this->args['accordion_id'] = $this->getAccordionId($this->args['variant']);

        $this->args['wysiwyg_classes'] = $this->getWysiwygClasses();

        match($this->args['variant']) {
            "content-warning" => $this->buildContentWarningArgs(),
            default => $this->buildDefaultArgs(),
        };
    }

    protected function getAccordionId(string $variant = 'basic'): string
    {
        static $ids = [];

        if (!isset($ids[$variant])) {
            $ids[$variant] = 0;
        }

        $id = ++$ids[$variant];

        return "$variant-$id";
    }

    protected function buildContentWarningArgs(): void
    {
        $this->args['heading'] = get_sub_field('heading');
        $this->args['content'] = get_sub_field('content');
    }

    protected function buildDefaultArgs(): void
    {
        $this->args['heading_level'] = get_sub_field('heading_level') ?? 3;
        $this->args['items'] = get_sub_field('items');

        array_walk($this->args['items'], function (&$item, $i) {
            if (is_array($item['link'])) {
                $this->handleExternalLink($item['link']);
            }

            $item['id'] = $i + 1;
        });
    }
}
