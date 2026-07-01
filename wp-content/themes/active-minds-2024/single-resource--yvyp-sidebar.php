<?php
// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\Resource)) {
    return;
}

$downloads = $am_post->getDownloads();
?>

<aside id="sticky-sidebar"
       class="z-50 order-first lg:order-last bg-white sticky top-0 max-h-[85dvh] h-fit rounded-b-[8px] shadow-collage p-[32px] transition-all duration-300 ease-in-out col-span-12 lg:col-span-4 lg:mb-[80px] flex flex-col"
       x-data="{ expanded: window.innerWidth >= 1024, hasToC: false, hasAction: <?= $am_post->hasAction() ? 'true' : 'false' ?>, hasDownloads: <?= !empty($downloads) ? 'true' : 'false' ?> }">
    <div class="flex flex-col gap-[32px] min-h-0">
        <div class="flex items-center justify-between w-full">
            <header id="progress-bar-wrapper" class="flex-grow">
                <div class="flex justify-between mb-1 text-xs text-gray-medium w-full">
                    <span class="block" id="percentage">0%</span>
                    <span class="block">100%</span>
                </div>
                <div class="w-full bg-gray-light/25 rounded-[2px] h-[6px]">
                    <div class="bg-blue-medium h-[6px] rounded-[2px]" style="width: 0;" id="progress-bar"></div>
                </div>
            </header>

            <button
                @click="expanded = !expanded"
                x-show="hasToC || hasAction || hasDownloads"
                x-cloak
                class="ml-[16px] flex flex-col justify-between w-[24px] h-[18px] focus:outline-none group"
                aria-label="Toggle Sidebar Menu"
            >
                <span class="block h-[2px] w-full bg-blue-dark transition-all duration-300" :class="expanded ? 'rotate-45 translate-y-[8px]' : ''"></span>
                <span class="block h-[2px] w-full bg-blue-dark transition-all duration-300" :class="expanded ? 'opacity-0' : ''"></span>
                <span class="block h-[2px] w-full bg-blue-dark transition-all duration-300" :class="expanded ? '-rotate-45 -translate-y-[8px]' : ''"></span>
            </button>
        </div>

        <div class="flex flex-col gap-[32px] transition-all duration-300 min-h-0"
             x-show="expanded"
             x-cloak
             x-collapse>
            
            <hr class="h-[1px] w-full border-0 bg-blue-light" x-show="hasToC">

            <div class="w-full overflow-y-auto" id="sidebar--content-outline" x-show="hasToC" x-cloak>
                <p class="text-[20px/130%] text-blue-dark uppercase mb-[16px]"><?=__("Content Outline:", 'am2024')?></p>
                <ul id="ToC" class="list-disc pl-[24px]">
                    <!-- Dynamic ToC items will be injected here -->
                </ul>
            </div>

            <?php
            if (!empty($downloads) || $am_post->hasAction()) {
                ?>
                <hr class="h-[1px] w-full border-0 bg-blue-light">

                <?php
                if ($am_post->hasAction()) {
                    ?>
                    <a
                            class="inline-block typo-btnMD py-xs px-md md:py-sm md:px-lg rounded-sm text-gray bg-green-medium hover:bg-green-light w-full text-center transition-all duration-300 ease-in-out"
                            id="sidebar--take-action-btn"
                            href="#take-action"
                    >
                        <?php _e('Jump to Action', 'am2024'); ?>
                    </a>
                    <?php
                }

                if (!empty($downloads)) {
                    foreach ($downloads as $download) {
                        get_component('cta/button', 'sm', [
                                "btn" => [
                                        "color_classes" => 'text-blue-dark border-[2px] border-blue-dark hover:bg-blue-dark hover:text-white w-full text-center btn-sidebar-download',
                                        "link" => [
                                                "url" => $download['file_link'],
                                                "target" => '_blank',
                                                "title" => $download['display_text'],
                                                "force_download" => $download['force_download'],
                                                "is_download" => true,
                                                "is_external" => false,
                                        ],
                                ]
                        ]);
                    }

                }
                ?>
                <?php
            }
            ?>
        </div>
    </div>
</aside>