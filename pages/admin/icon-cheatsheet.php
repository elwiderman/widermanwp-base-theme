<?php
// the icon cheatsheet 

$icons = widerwp_icons();
?>

<div class="widerwp-admin cheatsheet">
    <div class="wrap">
        <div class="title-section">
            <h1 class="page-title">
                <?php _e('Icon CheatSheet', 'widerwp');?>
            </h1>
        </div>

        <div class="content-block">
            <?php
            foreach ($icons as $class => $icon) :
                $icon_class = '"icon-' . $class . '"';
                echo "
                <div class='col'>
                    <div>
                        <i class='icon-{$class}'></i> <span><b>{$icon}</b></span>
                    </div>
                    <div>
                        <input type='text' readonly value='<i class={$icon_class}></i>'>
                    </div>
                </div>";
            endforeach;
            ?>
        </div>
    </div>
</div>

