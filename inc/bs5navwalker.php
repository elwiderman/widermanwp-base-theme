<?php
// bs5 navwalker with collapse submenus
class Bootstrap5_Collapse_Walker extends Walker_Nav_Menu
{
    private $active_parents = [];

    private function normalize_classes($classes): array
    {
        if (is_string($classes)) {
            $classes = [$classes];
        } elseif (!is_array($classes)) {
            return [];
        }

        $normalized = [];

        foreach ($classes as $class) {
            if (is_string($class) && trim($class) !== '') {
                $parts = preg_split('/\s+/', trim($class));
                if ($parts) {
                    $normalized = array_merge($normalized, $parts);
                }
            }
        }

        return array_values(array_unique($normalized));
    }

    public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output)
    {
        if (!$element) {
            return;
        }

        $id_field = $this->db_fields['id'];

        $element->has_children = !empty($children_elements[$element->$id_field]);

        parent::display_element(
            $element,
            $children_elements,
            $max_depth,
            $depth,
            $args,
            $output
        );
    }

    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);

        $classes = [
            'collapse',
            'submenu',
            'ms-3',
        ];

        if (!empty($this->active_parents[$depth])) {
            $classes[] = 'show';
        }

        $submenu_id = !empty($this->active_parents[$depth . '_id'])
            ? $this->active_parents[$depth . '_id']
            : '';

        $output .= "\n{$indent}<ul";

        if ($submenu_id) {
            $output .= ' id="' . esc_attr($submenu_id) . '"';
        }

        $output .= ' class="' . esc_attr(implode(' ', $classes)) . '">';

        $output .= "\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);

        $output .= "{$indent}</ul>\n";

        unset($this->active_parents[$depth]);
        unset($this->active_parents[$depth . '_id']);
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth)
            ? str_repeat("\t", $depth)
            : '';

        $all_classes = $this->normalize_classes($item->classes ?? []);
        $all_classes[] = 'menu-item-' . $item->ID;

        $custom_classes = $this->normalize_classes(
            get_post_meta($item->ID, '_menu_item_classes', true)
        );

        $wp_classes = array_diff($all_classes, $custom_classes);

        $has_children = in_array(
            'menu-item-has-children',
            $all_classes,
            true
        );

        $is_active =
            in_array('current-menu-item', $all_classes, true) ||
            in_array('current-menu-parent', $all_classes, true) ||
            in_array('current-menu-ancestor', $all_classes, true) ||
            in_array('current_page_parent', $all_classes, true) ||
            in_array('current_page_ancestor', $all_classes, true);

        $collapse_id = 'submenu-' . $item->ID;

        $icon = '';

        if (function_exists('get_field')) {
            $icon_class = get_field(
                'icon_select',
                $item
            );

            if ($icon_class) {
                $icon = sprintf(
                    '<i class="icon-%s"></i>',
                    esc_attr($icon_class)
                );
            }
        }

        $li_classes = array_merge(['nav-item'], $wp_classes);

        if ($is_active) {
            $li_classes[] = 'active';
        }

        if ($has_children) {
            $li_classes[] = 'has-submenu';
        }

        $li_classes = array_unique($li_classes);

        $output .= $indent .
            '<li class="' . esc_attr(implode(' ', $li_classes)) . '">';

        $link_classes = ['nav-link'];

        if ($is_active) {
            $link_classes[] = 'active';
        }

        if ($has_children) {
            $link_classes = array_merge(
                $link_classes,
                ['d-flex', 'align-items-center', 'justify-content-between']
            );
        }

        if (!empty($custom_classes)) {
            $link_classes = array_merge($link_classes, $custom_classes);
        }

        $link_classes = array_unique($link_classes);
        $link_class_attr = esc_attr(implode(' ', $link_classes));

        if ($has_children) {
            $expanded = $is_active ? 'true' : 'false';

            $this->active_parents[$depth] = $is_active;
            $this->active_parents[$depth . '_id'] = $collapse_id;

            $output .= sprintf(
                '<a href="#%1$s"
                    class="%2$s"
                    data-bs-toggle="collapse"
                    role="button"
                    aria-expanded="%3$s"
                    aria-controls="%1$s">
                    <span>%4$s%5$s</span>
                    <i class="icon-chevron-down"></i>
                </a>',
                esc_attr($collapse_id),
                $link_class_attr,
                esc_attr($expanded),
                $icon,
                esc_html($item->title)
            );
        } else {
            $output .= sprintf(
                '<a href="%1$s" class="%2$s">
                    %3$s
                    <span>%4$s</span>
                </a>',
                esc_url($item->url),
                $link_class_attr,
                $icon,
                esc_html($item->title)
            );
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= "</li>\n";
    }
}
