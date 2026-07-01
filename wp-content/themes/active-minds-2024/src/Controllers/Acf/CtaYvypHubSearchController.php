<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;

class CtaYvypHubSearchController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'level' => get_sub_field('heading_level'),
            'text' => get_sub_field('heading_text'),
        ];

        $term_sort_method = get_sub_field('term_sort_method');

        $unsorted_terms = [
            ResourceHubTax::TAX_SLUG => get_sub_field('resource_hub_terms'),
            TopicTax::TAX_SLUG => get_sub_field('topics_terms'),
        ];

        $modified_unsorted_terms = [];
        foreach ($unsorted_terms as $tax => $terms) {
            if (empty($terms)) {
                continue;
            }

            foreach ($terms as $term) {
                $modified_unsorted_terms[] = [
                    'link' => get_term_link(term: $term, taxonomy: $tax),
                    'term' => $term,
                ];
            }
        }

        if (empty($modified_unsorted_terms)) {
            $this->args['terms'] = [];
        } else {
            match($term_sort_method) {
                "alphabetical" => usort($modified_unsorted_terms, fn($a, $b) => strcmp($a['term']->name, $b['term']->name)),
                "random" => shuffle($modified_unsorted_terms),
            };
            $this->args['terms'] = $modified_unsorted_terms;
        }
    }
}