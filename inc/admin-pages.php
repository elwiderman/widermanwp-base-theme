<?php
// custom admin pages

// add custom menu page to render the icon cheatsheet & book a consult cpt form data
add_action('admin_menu', 'widerwp_add_menu_to_admin_panel', 999);
function widerwp_add_menu_to_admin_panel() {
    // for the icon cheat sheet
    add_submenu_page(
        'theme-settings',
        __('Icons Cheatsheet', 'widerwp'),
        __('Icons Cheatsheet', 'widerwp'),
        'edit_posts', // this is the custom capability for the min contributer user role
        'icons-cheatsheet',
        'widerwp_render_icon_cheatsheet'
    );

    return false;
}

function widerwp_render_icon_cheatsheet() {
    get_template_part('pages/admin/icon-cheatsheet');
}
