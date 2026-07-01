<?php

namespace ActiveMinds;

use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;
use \src\Models\BlogPost;
use \src\Models\Page;
use \src\Models\Resource;
use \src\Models\VideoStory;
use \src\Routers\ResourceTemplateRouter;
use \src\Routers\RestRouter;
use \src\Search\AlgoliaSearch;
use \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;
use \src\Taxonomies\TypeTax;
use Timber\Timber;

class Theme
{
    const VERSION = "1.0.0"; // TODO: update each software release

    /**
     * Do not allow instances
     */
    private function __construct()
    {
    }



    /**
     * Primary method to bootstrap the theme
     */
    public static function init(): void
    {

        // Sets the default oembed width
        global $content_width;
        $content_width = "1110";

        static::configureBasicThemeSettings();
        static::addAdminPages();
        static::addThemeActions();
        static::addThemeFilters();
        static::registerCustomTaxonomies();
        static::registerCustomPostTypes();
        static::addImageSizes();
        static::configureTimber();
        AlgoliaSearch::init();
        static::loadEmbedProviders();
        static::loadRouters();
    }

    public static function configureBasicThemeSettings(): void
    {
        /**
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on am2024, use a find and replace
         * to change 'am2024' to the name of your theme in all the template files.
         */
        load_theme_textdomain('am2024', get_template_directory() . '/languages');

        /**
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support('title-tag');

        /**
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support('post-thumbnails');


        /**
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            )
        );

        // Add support for editor styles.
        add_theme_support('editor-styles');

        // Enqueue editor styles to TinyMCE
        add_editor_style('style-editor.css');

        // Add support for responsive embedded content.
        add_theme_support('responsive-embeds');

        // Remove support for block templates.
        remove_theme_support('block-templates');

        // add 'excerpt' boxes to pages
        add_post_type_support('page', 'excerpt');

        // remove built-in author support for blog posts as we have a custom method
        remove_post_type_support('post', 'author');
    }

    public static function addThemeActions(): void
    {
        // add CSS & JS to primary theme
        add_action('wp_enqueue_scripts', [
            static::class,
            'loadStyles',
        ], 100);

        // add CSS to admin area (not TinyMCE but actual dashboard)
        // Useful for styling ACF helper fields like color previews
        add_action('admin_enqueue_scripts', function () {
            wp_enqueue_style(
                handle: 'admin_css',
                src: get_template_directory_uri() . '/admin.css',
                deps: [],
                //                ver: static::VERSION,
                ver: filemtime(get_template_directory() . '/admin.css'), // cache bust based on filetime
            );
        });

        // add menus
        add_action('after_setup_theme', [
            static::class,
            'registerMenus',
        ]);

        add_action('acf/input/admin_footer', [
            static::class,
            'adminFooter',
        ]);

        // Set default order of search results to `relevance`
        add_action('pre_get_posts', function ($query) {
            if (!is_admin() && $query->is_main_query() && $query->is_search()) {
                $query->set('orderby', 'relevance');
            }
        });
    }

    public static function registerCustomTaxonomies(): void
    {
        ResourceHubTax::register();
        TypeTax::register();
        TopicTax::register();
    }

    public static function registerCustomPostTypes(): void
    {
        ResourcePostType::register();
        VideoStoryPostType::register();
    }

    public static function configureTimber(): void
    {
        // Initialize Timber.
        Timber::init();
        Timber::$dirname = [
            [
                'components',
//                'views',
            ],
        ];

        add_filter('timber/twig/functions', function (array $functions) {
            $functions['get_component'] = [
                'callable' => 'get_component',
            ];

            return $functions;
        });

        add_filter('timber/post/classmap', function (array $classmap) {
            $custom_classmap = [
                // Customize only the image class, not the general attachment class, replicating
                // Timber\Factory\PostFactory logic.
                'attachment' => function (\WP_Post $attachment) {
                    return wp_attachment_is_image($attachment)
                        ? \src\Models\Image::class : \Timber\Attachment::class;
                },
                'page' => Page::class,
                'post' => BlogPost::class,
                ResourcePostType::POST_TYPE => Resource::class,
                VideoStoryPostType::POST_TYPE => VideoStory::class,
            ];

            return array_merge($classmap, $custom_classmap);
        });

        add_filter('timber/twig/filters', function ($filters) {
            $filters['slug'] = [
                'callable' => '\sanitize_title',
            ];

            return $filters;
        });
    }

    public static function addThemeFilters(): void
    {

        add_filter('acf-flexible-content-preview.images_path', fn() => "img/component-previews");
        add_filter('acf-flexible-content-extended.images_path', fn() => "img/component-previews");
        add_filter('tiny_mce_before_init', [
            static::class,
            'addTailwindToTinyMce',
        ]);
        add_filter('acf/fields/wysiwyg/toolbars', [
            static::class,
            'customizeAcfWysiwyg',
        ]);

        add_filter('acf/format_value', function ($value, $post_id, $field) {
            $field_types = ['textarea', 'wysiwyg'];

            if ($value && in_array($field['type'], $field_types, true)) {
                $highlight_classes = 'inline not-italic bg-green-light rounded-[8px] px-[8px] box-decoration-clone';

                // Replace `{{h}}` and `{{/h}}` tags with `em`, for the text that will be highlighted.
                $value = str_replace('{{h}}', '<em class="' . $highlight_classes . '">', $value);
                $value = str_replace('{{/h}}', '</em>', $value);
            }

            return $value;
        }, 10, 3);

        add_filter('acf/format_value', function ($value, $post_id, $field) {
            $field_types = ['text'];

            if ($value && in_array($field['type'], $field_types, true)) {
                $underline_classes = 'underline-highlight';

                // Replace `{{u}}` and `{{/u}}` tags with `span`, for the text that will be underlined.
                $value = str_replace('{{u}}', '<span class="' . $underline_classes . '">', $value);
                $value = str_replace('{{/u}}', '</span>', $value);
            }

            return $value;
        }, 10, 3);

        // Filter available layouts for `column_layouts` field.
        add_filter('acf/prepare_field/key=field_6837188ef8b74_field_63fa7949d0222', function ($field) {

            // Remove any layouts that are full width (don't have a container),
            // so can't be used in columns
            foreach ($field['layouts'] as $key => $layout) {
                $is_full_width = true;

                foreach ($layout['sub_fields'] as $i => $layout_field) {
                    // Hide container field and tab for this layout, as theses settings aren't
                    // used inside a column
                    if (
                        $layout_field['name'] === 'container' ||
                        ($layout_field['type'] === 'tab' && $layout_field['label'] === 'Container')
                    ) {
                        $is_full_width = false;
                        unset($field['layouts'][$key]['sub_fields'][$i]);
                    }
                }

                // Remove full width components from layout selector inside columns
                if ($is_full_width) {
                    unset($field['layouts'][$key]);
                }
            }

            return $field;
        });

        // Filter available Resource Hubs.
        add_filter('acf/prepare_field/key=field_692373d232ef7_field_6923727d751e7', function ($field) {
            // IMPORTANT: Terms without any posts will not appear as options.
            $field['choices'] = [];

            $resource_hubs = get_terms([
                'taxonomy' => ResourceHubTax::TAX_SLUG,
                'parent' => 0,
            ]);

            if (!is_wp_error($resource_hubs) && is_array($resource_hubs)) {
                foreach ($resource_hubs as $hub_term) {
                    // Use YVYP sub terms as separate hubs
                    if ($hub_term->term_id === 13) {
                        $subterms = get_terms([
                            'taxonomy' => ResourceHubTax::TAX_SLUG,
                            'parent' => $hub_term->term_id,
                        ]);

                        $field['choices'][$hub_term->name] = [];

                        if (!is_wp_error($subterms) && is_array($subterms)) {
                            foreach ($subterms as $subterm) {
                                $field['choices'][$hub_term->name][$subterm->slug] = $subterm->name;
                            }
                        }
                    } else {
                        $field['choices'][$hub_term->slug] = $hub_term->name;
                    }
                }
            }

            return $field;
        });

        add_filter('get_the_archive_title_prefix', '__return_false');
        add_filter('acf/settings/row_index_offset', '__return_zero'); // Use zero-based index for ACF `get_row_index()`

        \src\Hooks\Media::init();
    }

    public static function addImageSizes(): void
    {
        add_image_size('sq-sm', 250, 250, ['center', 'center']);
        add_image_size('sq-md', 500, 500, ['center', 'center']);
        add_image_size('sq-lg', 1000, 1000, ['center', 'center']);

        add_image_size('rect-2x1-sm', 200, 100, ['center', 'center']);
        add_image_size('rect-2x1-md', 400, 200, ['center', 'center']);

        add_image_size('rect-2x3-sm', 200, 300, ['center', 'center']);
        add_image_size('rect-2x3-md', 400, 600, ['center', 'center']);

        add_image_size('rect-3x1-sm', 500, 167, ['center', 'center']);
        add_image_size('rect-3x1-md', 1000, 334, ['center', 'center']);
        add_image_size('rect-3x1-lg', 1500, 500, ['center', 'center']);

        add_image_size('rect-3x2-sm', 300, 200, ['center', 'center']);
        add_image_size('rect-3x2-md', 600, 400, ['center', 'center']);

        add_image_size('rect-4x3-sm', 400, 300, ['center', 'center']);
        add_image_size('rect-4x3-md', 800, 600, ['center', 'center']);

        add_image_size('rect-5x3-sm', 360, 216, ['center', 'center']);
        add_image_size('rect-5x3-md', 720, 432, ['center', 'center']);

        add_image_size('rect-16x9-sm', 427, 240, ['center', 'center']);
        add_image_size('rect-9x16-sm', 240, 427, ['center', 'center']);
        add_image_size('rect-9x16-md', 480, 864, ['center', 'center']);

        add_image_size('rect-21x9-md', 1000, 429, ['center', 'center']);
        add_image_size('rect-21x9-lg', 1440, 617, ['center', 'center']);

        // Register the three useful image sizes for use in Add Media modal
        add_filter('image_size_names_choose', function ($sizes) {
            return $sizes + [
                'sq-sm' => '1:1 SM Square 250x250',
                'sq-md' => '1:1 MD Square 500x500',
                'sq-lg' => "1:1 LG Square 1000x1000",

                'rect-2x1-sm' => '2:1 SM Rect (landscape) 200x100',
                'rect-2x1-md' => '2:1 MD Rect (landscape) 400x200',

                'rect-2x3-sm' => '2:3 SM Rect (portrait) 200x300',
                'rect-2x3-md' => '2:3 MD Rect (portrait) 400x600',

                'rect-3x1-sm' => '3:1 SM Rect (landscape) 500x167',
                'rect-3x1-md' => '3:1 MD Rect (landscape) 1000x334',
                'rect-3x1-lg' => '3:1 LG Rect (landscape) 1500x500',

                'rect-3x2-sm' => '3:2 SM Rect (landscape) 300x200',
                'rect-3x2-md' => '3:2 MD Rect (landscape) 600x400',

                'rect-4x3-sm' => '4:3 SM Rect (landscape) 400x300',
                'rect-4x3-md' => '4:3 MD Rect (landscape) 800x600',

                'rect-5x3-sm' => '5:3 SM Rect (landscape) 360x216',
                'rect-5x3-md' => '5:3 MD Rect (landscape) 720x432',

                'rect-9x16-sm' => '9:16 SM Rect (portrait) 240x427',
                'rect-9x16-md' => '9:16 MD Rect (portrait) 480x864',

                'rect-16x9-sm' => '16:9 SM Rect (landscape) 427x240',
                'rect-21x9-md' => '16:9 MD Rect (landscape) 1000x429',
            ];
        });

        add_action('admin_init', function () {
            $image_set = get_option('image_default_link_type');

            if ($image_set !== 'none') {
                update_option('image_default_link_type', 'none');
            }
        }, 10);
    }

    /**
     * Enqueues styles, fonts, and scripts
     */
    public static function loadStyles(): void
    {
        $font_awesome_kit_id = ""; // TODO, if you want to use fontwawesome
        if ($font_awesome_kit_id) {
            wp_enqueue_script(
                    handle:'fontawesome',
                    src: "https://kit.fontawesome.com/$font_awesome_kit_id.js",
                    ver: 6,
                    args: [
                            'strategy' => 'async',
                            'in_footer' => true,
                    ],
            );
        }
        wp_enqueue_style(
            handle:'am2024-style',
            src: get_stylesheet_uri(),
            ver: filemtime(get_template_directory() . '/style.css'), // cache bust based on filetime
        );

        wp_enqueue_script(
            handle: 'am2024-script',
            src: get_template_directory_uri() . '/assets/script.min.js',
            ver: filemtime(get_template_directory() . '/assets/script.min.js'), // cache bust based on filetime
            args: [
                'in_footer' => true,
            ],
        );

        wp_get_script_tag([
            'src' => get_template_directory_uri() . '/assets/script.min.js',
            'defer' => true,
        ]);

        // Remove WordPress automated styles
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('wc-block-style'); // REMOVE WOOCOMMERCE BLOCK CSS
        wp_dequeue_style('global-styles'); // REMOVE THEME.JSON

        // Remove the algolia-autocomplete.css.
        wp_dequeue_style('algolia-autocomplete');
    }

    public static function addAdminPages(): void
    {
        add_action('acf/init', function () {
            if (!function_exists('acf_add_options_page') || !function_exists('acf_add_options_sub_page')) {
                return;
            }

            $parent = [
                'page_title'    => 'Theme Global Settings',
                'menu_title'    => 'Theme Global Settings',
                'menu_slug'     => 'theme-settings',
                'capability'    => 'edit_others_posts',
                'redirect'      => true,
                'position'      => 58.1,
                'icon_url'      => 'dashicons-admin-generic',
            ];

            acf_add_options_page($parent);

            ##############################
            ## RECOMMENDATION: KEEP A -> Z
            ##############################


            acf_add_options_sub_page([
                'page_title'    => 'General Settings',
                'menu_title'    => 'General Settings',
                'parent_slug'   => 'theme-settings',
            ]);

            acf_add_options_sub_page([
                'page_title'    => 'Resources Settings',
                'menu_title'    => 'Resources Settings',
                'parent_slug'   => 'theme-settings',
            ]);
        });
    }

    /**
     * @see https://support.advancedcustomfields.com/forums/topic/allow-select2-fields-to-render-html-again/
     */
    public static function adminFooter(): void
    {
        ?>
        <script>
          acf.add_filter('select2_args', function(args) {
            args.templateSelection = function(selection) {
              var $selection = jQuery('<span class="acf-selection"></span>');

              $selection.html(acf.escHtml(selection.text));
              $selection.data('element', selection.element);

              return $selection;
            }

            args.templateResult = function(selection) {
              var $selection = jQuery('<span class="acf-selection"></span>');

              $selection.html(acf.escHtml(selection.text));
              $selection.data('element', selection.element);

              return $selection;
            }

            return args;
          });
        </script>
        <?php
    }

    /**
     * Add the block editor class to TinyMCE.
     *
     * This allows TinyMCE to use Tailwind Typography styles.
     *
     * @param array|null $settings TinyMCE settings.
     * @return array
     */
    public static function addTailwindToTinyMce(?array $settings): array
    {
        $settings['body_class'] = 'block-editor-block-list__layout';
        return $settings;
    }

    public static function customizeAcfWysiwyg(?array $toolbars): array
    {
        $toolbars['Basic'][1] =
            [
                'removeformat',
                'formatselect',
//                'styleselect',
                ...$toolbars['Basic'][1],
            ];

        return $toolbars;
    }

    public static function loadEmbedProviders(): void
    {
        \src\Embeds\Facebook::init();
        \src\Embeds\Instagram::init();
        \src\Embeds\Threads::init();
        \src\Embeds\Video::init();
    }

    public static function loadRouters(): void
    {
        new RestRouter();
        ResourceTemplateRouter::route();
    }
}
