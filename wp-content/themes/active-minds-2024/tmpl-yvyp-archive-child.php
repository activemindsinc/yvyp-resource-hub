<?php
// We use the YVYP Archive Controller because although this is a basic Video Story archive
// the designs ditacte it behaves like the YVYP sub-child tax term archives
$controller = new \src\Controllers\Pages\YvypArchiveController();

get_header();
?>

    <main id="main">
        <?php
        $controller->renderHeader();

        ?>
        <div class="container">
            <section class="grid-std gap-y-lg mb-[48px]">
                <?php
                if (have_posts()) {
                    global $wp_query;
                    $cards = $controller->transformCardData($wp_query->posts);
                    foreach ($cards as $card) {
                        ?>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                            <?php
                            get_component(
                                slug: 'card/resource-card',
                                name: '',
                                args: [
                                        "card" => $card
                                ]
                            );
                            ?>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <p class="typo-p1 col-span-12"><?= __('No resources found', 'am2024') ?></p>
                    <?php
                }
                ?>
            </section>
        </div>

        <div class="mb-[48px]">
            <?php $controller->renderPagination(); ?>
        </div>

        <div class="md:mb-section-break-has-bg">
            <?php $controller->renderFooter(); ?>
        </div>

    </main><!--- #main --->

<?php
get_footer();
