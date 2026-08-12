<?php
/**
 * UI Helper Functions for TennisHub Padel
 */

if (!function_exists('money')) {
    function money($value) {
        return 'Rs. ' . number_format((float)$value);
    }
}

if (!function_exists('render_button')) {
    /**
     * Render a standardized button or anchor button link
     * Variants: 'primary', 'secondary', 'dark', 'outline', 'ghost'
     */
    function render_button($text, $href = null, $variant = 'primary', $icon = null, $extraAttrs = '', $extraClasses = '') {
        $iconHtml = $icon ? '<i class="' . htmlspecialchars($icon) . '"></i> ' : '';
        $classes = 'btn btn-' . htmlspecialchars($variant) . ($extraClasses ? ' ' . htmlspecialchars($extraClasses) : '');
        
        if ($href !== null) {
            return '<a href="' . htmlspecialchars($href) . '" class="' . $classes . '" ' . $extraAttrs . '>' . $iconHtml . htmlspecialchars($text) . '</a>';
        }
        return '<button type="button" class="' . $classes . '" ' . $extraAttrs . '>' . $iconHtml . htmlspecialchars($text) . '</button>';
    }
}

if (!function_exists('render_badge')) {
    /**
     * Render a product tag or promo badge
     * Variants: 'default', 'dark', 'sale', 'new'
     */
    function render_badge($text, $variant = 'default') {
        if (!$text) return '';
        $classes = 'badge badge-' . htmlspecialchars(strtolower($variant));
        return '<span class="' . $classes . '">' . htmlspecialchars($text) . '</span>';
    }
}
