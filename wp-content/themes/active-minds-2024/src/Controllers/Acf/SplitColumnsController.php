<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeclass SplitColumnsController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $background_color = get_sub_field('background_color');
        if ($background_color !== "none") {
            $this->useFullWidthContainer();
            $this->args['container']['outer_classes'] .= " {$background_color}";
            $this->args['container']['inner_classes'] .= "container py-[80px]";
        }

        $columns = [];
        $variant = get_sub_field('variant') ?? '1-1';

        while (have_rows('columns')) {
            the_row();
            $row_index = get_row_index();

            $column = [
                'components' => [],
                'classes' => 'col-span-12 ' . $this->getColumnClasses($row_index, $variant),
            ];

            while (have_rows('column_layouts')) {
                the_row();

                $component = get_component_in_page_builder_layout();

                if ($component !== false) {
                    $column['components'][] = $component;
                }
            }

            $columns[] = $column;
        }

        $this->args['columns'] = $columns;
    }

    protected function getColumnClasses($index, $variant): string
    {
        $classes = match ($variant) {
            '1-2' => ['md:col-span-4', 'md:col-span-8'],
            '2-1' => ['md:col-span-8', 'md:col-span-4'],
            default => ['md:col-span-6', 'md:col-span-6'],
        };

        return $classes[$index];
    }
}
