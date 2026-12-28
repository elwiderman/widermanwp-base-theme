<?php
add_action('wp_enqueue_scripts', 'widerwp_framework_scripts', 1000);
function widerwp_framework_scripts() {

    $path = get_template_directory_uri();

    // Load site libs js files in footer
    wp_deregister_script('bootstrap'); // to prevent clash with plugins calling bootstrap 3 or 4

    wp_enqueue_script('site-scripts', $path . widerwp_get_hashed_assets('js/app.js'), '', '', false);

    if (is_front_page()) {
        wp_enqueue_script('home-scripts', $path . widerwp_get_hashed_assets('js/home.js'), '', '', false);
        // wp_enqueue_style('home-css', $path . widerwp_get_hashed_assets('scss/home.scss'), array(), '', 'all');
    }

    // check if woo is active
    if (class_exists('WooCommerce')) {
        if (is_product()) {
            // wp_enqueue_style('prod-single-css', $path . widerwp_get_hashed_assets('scss/single-product.scss'), array(), '', 'all');
    
            // wp_localize_script('woo-formula-scripts', 'WPURLS', array(
            //     'ajaxurl'       => admin_url('admin-ajax.php'),
            //     'cart_nonce'    => wp_create_nonce('update_cart_nonce'),
            // ));
        }
    
        if (is_cart() || is_checkout()) {
            // wp_enqueue_style('cart-checkout-css', $path . widerwp_get_hashed_assets('scss/cart-checkout.scss'), array(), '', 'all');
        }
    
        if (is_shop() || is_tax(['product_cat', 'product_brand'])) {
            // wp_enqueue_style('shop-css', $path . widerwp_get_hashed_assets('scss/shop.scss'), array(), '', 'all');
        }
    }



    // the stylesheets
    global $wp_styles; // Call global $wp_styles variable to add conditional wrapper around ie stylesheet the WordPress way

    // Register main stylesheet
    wp_enqueue_style('common-css', $path . widerwp_get_hashed_assets('scss/common.scss'), array(), '', 'all');
}



add_action('admin_enqueue_scripts', 'widerwp_admin_admin_js_css');
function widerwp_admin_admin_js_css($hook) {
    $path = get_template_directory_uri();
    // echo '<pre style="margin:100px 0 0 240px;">';
    // var_dump($hook);
    // echo '</pre>';

    if ($hook == 'theme-settings_page_icons-cheatsheet') {
        wp_enqueue_style('admin-css', $path . widerwp_get_hashed_assets('scss/admin.scss'), array(), '', 'all');
    }
}



/**
 * ref - https://danielshaw.co.nz/wordpress-cache-busting-json-hash-map/
 * Serve theme styles via a hashed filename instead of WordPress' default style.css.
 *
 * Checks for a hashed filename as a value in a JSON object.
 * If it exists: the hashed filename is enqueued in place of style.css.
 * Fallback: the default style.css will be passed through.
 *
 * @param string $css is WordPress’ required, known location for CSS: style.css
 */

function widerwp_get_hashed_assets($real_file) {
    $map = get_template_directory() . '/dist/parcel-manifest.json';
    static $hash = null;

    if ( null === $hash ) {
        $hash = file_exists( $map ) ? json_decode( file_get_contents( $map ), true ) : [];
    }

    if ( array_key_exists( $real_file, $hash ) ) {
        return '/dist' . $hash[ $real_file ];
    }

    return false;
}


/**
 * Add type="module" for scripts that are ES modules (Parcel outputs ESM files).
 * This inspects the enqueued script file on disk and, if it starts with an `import` statement,
 * rewrites the script tag to include `type="module"` so browsers parse it as an ES module.
 */
// add_filter('script_loader_tag', 'widerwp_mark_module_scripts', 10, 3);
function widerwp_mark_module_scripts($tag, $handle, $src) {
    // Only act on scripts with a src
    if (empty($src)) {
        return $tag;
    }

    // Convert public URL to filesystem path inside the theme directory
    $template_dir_uri = get_template_directory_uri();
    $template_dir_path = get_template_directory();

    if (strpos($src, $template_dir_uri) === 0) {
        $relative = substr($src, strlen($template_dir_uri));
        $file_path = $template_dir_path . $relative;

        if (file_exists($file_path) && is_readable($file_path)) {
            // Read first 128 bytes to check for `import` at top
            $fh = fopen($file_path, 'r');
            if ($fh) {
                $start = fread($fh, 128);
                fclose($fh);

                // If it looks like an ES module (starts with import or export), mark it
                if (preg_match('/^\s*(import|export)\b/', $start)) {
                    // If tag already has type attribute, leave it alone
                    if (stripos($tag, 'type=') !== false) {
                        return $tag;
                    }

                    // inject type="module" right after <script
                    $tag = preg_replace('/<script(\s+)/', '<script type="module" $1', $tag, 1);
                }
            }
        }
    }

    return $tag;
}