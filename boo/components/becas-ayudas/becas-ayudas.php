<?php
$tabs = [
    'madrid' => 'Madrid', 
    'valencia-castellon' => 'Valencia y Castellon', 
    'sevilla' => 'Sevilla'
];

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : array_key_first($tabs);
?>
<div class="s-submenu wp-block-columns">
    <ul class="__items menu-tabs">
        <?php foreach ($tabs as $tab_slug => $tab_name){ ?>
            <li data-id="<?php echo $tab_slug; ?>" class="item <?php echo ($tab_slug === $active_tab) ? 'active' : ''; ?>" >
                <span>
                    <?php echo esc_html($tab_name); ?>  
                </span>
            </li>
        <?php } ?>
    </ul>
</div>

<?php foreach ($tabs as $tab_slug => $tab_name){ ?>
    <div id="<?php echo $tab_slug; ?>" class="mb-xxxl tab-content active <?php echo ($tab_slug === $active_tab) ? 'active' : ''; ?> <?php echo ($tab_slug === $active_tab) ? 'visible' : ''; ?>">
        <div class="becas-ayudas wp-block-column is-layout-flow wp-block-column-is-layout-flow">
            <div class="wp-block-group details-group mb-lg">
                <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
                    <?php
                        $content = get_post_field('post_content', $post->ID);
                        $pattern = '/<section[^>]*id="' . preg_quote($tab_slug, '/') . '"[^>]*>(.*?)<\/section>/is'; 
                        preg_match($pattern, $content, $matches);
                        
                        if (!empty($matches)) {
                            echo apply_filters('the_content', $matches[1]); 
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

