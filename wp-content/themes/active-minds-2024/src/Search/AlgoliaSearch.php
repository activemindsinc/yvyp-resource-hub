<?php

namespace ActiveMinds\Search;



use ActiveMinds\CPT\ChapterPostType;
use ActiveMinds\CPT\EventPostType;
use ActiveMinds\CPT\ExternalNewsPostType;
use ActiveMinds\CPT\PartnerPostType;
use ActiveMinds\CPT\PersonaPostType;
use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;
use WP_Post;

class AlgoliaSearch {
   public static function init(): void {
//       add_filter( 'algolia_indices', [static::class, 'disableIndicesByDefault'] );

       add_filter( 'algolia_post_shared_attributes', [static::class, 'addAcfFields'], 1, 2 );
       add_filter( 'algolia_searchable_post_shared_attributes', [static::class, 'addAcfFields'], 1, 2 );

       add_filter( 'algolia_searchable_post_shared_attributes', [static::class, 'removePostAuthor'], 10 );

       add_filter( 'algolia_searchable_posts_index_settings', [static::class, 'removePostAuthorFromSettings'] );
   }

   /**
    * Disables certain post types from being indexed
    * @see  https://github.com/WebDevStudios/wp-search-with-algolia/wiki/Filter-Hooks#filter-example
    */
//   public static function excludePostTypes(): array {
//        return [];
//   }

    /**
     * Disables the creation of all indices by default.
     *
     * @param array $indices The original indices array.
     *
     * @return array An empty array to disable all indices.
     */
//   public static function disableIndicesByDefault(array $indices): array {
//       return [];
//   }

    /**
     * Gets ACF fields that are likely to be text or wysiwyg fields for inclusion in Algolia's index
     *
     * @param array   $attributes
     * @param WP_Post $post
     *
     * @return array
     */
   public static function addAcfFields(array $attributes, WP_Post $post): array {
       $extendable_post_types = [
           'post',
           'page',
           ChapterPostType::POST_TYPE,
           EventPostType::POST_TYPE,
           ExternalNewsPostType::POST_TYPE,
           PartnerPostType::POST_TYPE,
           PersonaPostType::POST_TYPE,
           ResourcePostType::POST_TYPE,
           VideoStoryPostType::POST_TYPE,
       ];

       if (! in_array($post->post_type, $extendable_post_types, false) ) {
           // if the post type is not extendable, return the attributes as is
           return $attributes;
       }

       global $wpdb;
       // format: layouts_{{ x }}_{{comp_name_with_possible_underscores}}_{{ text/content/title/link/wysiwyg/bio/description/name/affiliation/label/location }}

       $fields = [
           'layouts_%_text',
           'layouts_%_content',
           'layouts_%_title',

           // Note: many links are simply "learn more" which might make this messy, aside from accessibility concerns.
           // If it becomes too much, we should comment this out
           'layouts_%_link',

           'layouts_%_wysiwyg',
           'layouts_%_bio',
           'layouts_%_description',
           'layouts_%_name',
           'layouts_%_affiliation',
           'layouts_%_label',
           'layouts_%_location',
       ];
       $query = "SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = {$post->ID} AND (%s)";
       $like_query = "";
       foreach($fields as $idx => $field) {
           if ($idx > 0) {
               $like_query .= "OR ";
           }

           $like_query .= "meta_key LIKE '{$field}'";
       }
       $query = sprintf($query, $like_query);
       $acf_content = $wpdb->get_col( $query );
       if (empty($acf_content)) {
           return $attributes;
       }

       foreach ($acf_content as $idx => $content) {

           // allow for links
           if (is_serialized($content)) {
               $content = maybe_unserialize($content);
               if (!is_array($content)) {
                   continue;
               }

               if (!empty($content['title'])) {
                   $attributes['acf_content_' . $idx] = $content['title'];
               }

               // in any other serialized case, ignore the content
               continue;
           }
           $attributes['acf_content_' . $idx] = $content;
       }

       // Always return the value we are filtering.
       return $attributes;
   }

   /**
    * Removes post_author from the attributes
    *
    * @param array $attributes
    *
    * @return array
    */
   public static function removePostAuthor(array $attributes): array {
       if (isset($attributes['post_author'])) {
           unset($attributes['post_author']);
       }

       return $attributes;
   }

   /**
    * Removes post_author from searchable attributes and attributes for faceting in index settings
    *
    * @param array $settings
    *
    * @return array
    */
   public static function removePostAuthorFromSettings(array $settings): array {
       if (isset($settings['searchableAttributes'])) {
           $settings['searchableAttributes'] = array_filter($settings['searchableAttributes'], function ($attribute) {
               return strpos($attribute, 'post_author') === false;
           });
           $settings['searchableAttributes'] = array_values($settings['searchableAttributes']);
       }

       if (isset($settings['attributesForFaceting'])) {
           $settings['attributesForFaceting'] = array_filter($settings['attributesForFaceting'], function ($attribute) {
               return strpos($attribute, 'post_author') === false;
           });
           $settings['attributesForFaceting'] = array_values($settings['attributesForFaceting']);
       }

       return $settings;
   }
}
