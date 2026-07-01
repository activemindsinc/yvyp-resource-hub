<?php

namespace ActiveMinds\Controllers\Acf;

use \src\Controllers\Traits\ExternalLinkTrait;
use \src\Controllers\Traits\WysiwygTrait;
use \src\CPT\ResourcePostType;
use Timber\Timber;
use WP_Query;

abstract class ComponentControllerBase
{
    use ExternalLinkTrait;
    use WysiwygTrait;

    protected static bool|string $container_override = false;

    protected static bool $has_enqueued_scripts = false;

    protected bool $has_built_args = false;
    protected array $args = [];

    public function __construct(
        public string $layout,
        public int $object_id,
        public int $row_idx,
        public bool $apply_formatting = true,
        public array $opts = [],
    ) {
        $this->buildArgs();

        if (!static::$has_enqueued_scripts && method_exists($this, 'enqueueScripts')) {
            // Component is loaded after wp_enqueue_scripts action is completed,
            // so enqueue when footer is loaded. `'in_footer'` arg must be `true`.
            add_action('wp_footer', [$this, 'enqueueScripts']);
            static::$has_enqueued_scripts = true;
        }
    }

    public function buildArgs(): void
    {
        $this->buildCommonArgs();
        $this->buildComponentArgs();

        $this->has_built_args = true;
    }

    public function getArgs(): array
    {
        if ($this->has_built_args) {
            return $this->args;
        }

        $this->buildArgs();

        return $this->args;
    }

    abstract public function buildComponentArgs(): void;

    public function buildCommonArgs(): void
    {
        // allow skipping this for easier overrides
        if (isset($this->opts['build_common_args']) && !$this->opts['build_common_args']) {
            return;
        }

        $this->args['context'] = Timber::context();

        $this->loadContainer();
        $this->loadSpacing();
        $this->loadMetadata();

        // Allow adding html attributes, e.g. aria-*, to the component section
        $this->args['component_attrs'] = [];
    }

    /**
     * Force overrides of container values, useful for child classes. Sets 100% of viewport width
     * @return void
     */
    public function useFullWidthContainer(): void
    {
        // default to full-width for anything without settings
        $this->args['container'] = [
            'outer_classes' => null,
            'inner_classes' => null,
        ];
    }

    /**
     * Force overrides of container values, useful for child classes. Sets a grid at 12 columns
     * @return void
     */
    public function useContentWidthContainer(): void
    {
        $this->args['container'] = [
            'outer_classes' => 'container',
            'inner_classes' => "",
        ];
    }

    /**
     * Returns the container override value, if set.
     * @return bool|string
     */
    public static function getContainerOverride(): bool|string
    {
        return self::$container_override;
    }

    /**
     * Set to [false, 'full-width', 'content-width'] to override the default container behavior.
     * Useful for templates that need to force a specific container, such as the YVYP Single Resource teplate
     * @param bool|string $container_override
     * @return void
     */
    public static function setContainerOverride(bool|string $container_override): void
    {
        self::$container_override = $container_override;
    }

    public function loadContainer(): void
    {
        if (static::$container_override) {
            match(static::$container_override) {
                'full-width' => $this->useFullWidthContainer(),
                'content-width' => $this->useContentWidthContainer(),
                default => ''
            };
            return;
        }

        $container = get_sub_field('container');
        if (empty($container)) {
            $this->useFullWidthContainer();
            return;
        }

        $width_class = match ($container['width']) {
            'wide' => 'col-span-12',
            // default = narrow
            default => 'col-span-12 lg:col-span-10 xl:col-span-8',
        };

        if ($container['width'] === 'wide') {
            $alignment_class = '';
        } else {
            $alignment_class = match ($container['alignment']) {
                'middle' => 'lg:col-start-2 xl:col-start-3',
                'right' => 'lg:col-start-3 xl:col-start-5',
                // default = left
                default => '',
            };
        }

        $this->args['container'] = [
            ...$container,
            'outer_classes' => 'container grid-std',
            'inner_classes' => "$width_class $alignment_class",
        ];
    }

    public function loadSpacing(): void
    {
        // If we add additional spacing, we should load them here
        $this->loadSpacingV1();
    }

    /**
     * We use version control here for backwards compatability
     * @return void
     */
    protected function loadSpacingV1(): void
    {
        $spacing = get_sub_field('spacing_v1');

        $spacing = [
            'padding_bottom' => match ($spacing['padding_bottom']) {
                'pb-0' => '', // omit pb-0 as it's already the default value
                'auto' => 'pb-container-default', //
                default => $spacing['padding_bottom'],
            },
            'margin_bottom' => match ($spacing['margin_bottom']) {
                // just skip the mb class when there's no need to apply it
                'auto',
                'mb-0',
                '',
                null => '',

                // in any other case, use the manually specified value from the app
                default => $spacing['margin_bottom'],
            },
        ];

        $this->args['spacing'] = $spacing;
    }

    public function loadMetadata(): void
    {
        $this->args['css_classes'] = get_sub_field('css_classes', false);
        $this->args['element_id'] = get_sub_field('element_id', false);
    }

    public function loadPagination(WP_Query $query): void
    {
        $this->args['pagination'] = [
            "total" => $query->max_num_pages,
            'current' => max(1, get_query_var('paged')),
        ];
    }
}
