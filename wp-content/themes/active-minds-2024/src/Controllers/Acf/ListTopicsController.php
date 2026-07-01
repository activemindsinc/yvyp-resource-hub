<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse \src\Collectors\Collector;
use \src\Taxonomies\TopicTax;
use WP_Term;


class ListTopicsController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['content'] = get_sub_field('content');
        $this->args['wysiwyg_classes'] = $this->getWysiwygClasses();

        $terms = get_terms([
            'taxonomy' => TopicTax::TAX_SLUG,
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ]);
        $this->args['terms'] = [];
        foreach ($terms as $term) {
            $this->args['terms'][] = [
                'link' => get_term_link(term: $term, taxonomy: TopicTax::TAX_SLUG),
                'term' => $term,
            ];
        }
//        array_map(function (WP_Term &$term) {
//            $term->link = get_term_link(term: $term, taxonomy: TopicTax::TAX_SLUG);
//        }, $this->args['terms']);
    }
}