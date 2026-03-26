<?php
/**
 * Plugin Name: FYIPedia Drink Embed
 * Plugin URI: https://github.com/fyipedia/fyipedia-drink-embed-wp
 * Description: Embed Beverage FYI widgets — cocktail recipes, wine pairings, beer styles, coffee guides, whiskey profiles, tea varieties, sake grades.
 * Version: 1.0.0
 * Author: FYIPedia
 * Author URI: https://fyipedia.com
 * License: MIT
 * Text Domain: fyipedia-drink-embed
 */

if (!defined('ABSPATH')) exit;

// ─── oEmbed Provider Registration ──────────────────────────────────────────
function drinkfyi_register_oembed_providers() {
    $sites = array(
        'cocktailfyi.com',
        'vinofyi.com',
        'beerfyi.com',
        'brewfyi.com',
        'whiskeyfyi.com',
        'teafyi.com',
        'nihonshufyi.com',
    );
    foreach ($sites as $domain) {
        wp_oembed_add_provider(
            "https://{$domain}/*",
            "https://{$domain}/oembed",
            false
        );
    }
}
add_action('init', 'drinkfyi_register_oembed_providers');

// ─── Script Enqueue ────────────────────────────────────────────────────────
function drinkfyi_enqueue_script($site) {
    $handle = "drinkfyi-{$site}";
    if (!wp_script_is($handle, 'enqueued')) {
        wp_enqueue_script(
            $handle,
            "https://cdn.jsdelivr.net/npm/{$site}-embed@1/dist/embed.min.js",
            array(),
            '1.0.0',
            true
        );
    }
}

// ─── Shortcodes ────────────────────────────────────────────────────────────

/**
 * Recipe / Detail card shortcode.
 *
 * Usage:
 *   [drinkfyi-recipe site="cocktailfyi" slug="margarita" theme="light" style="modern"]
 *   [drinkfyi-recipe site="vinofyi" slug="chateau-margaux" theme="dark"]
 *   [drinkfyi-recipe site="beerfyi" slug="american-ipa"]
 *   [drinkfyi-recipe site="whiskeyfyi" slug="highland-single-malt"]
 *   [drinkfyi-recipe site="teafyi" slug="dragonwell"]
 *   [drinkfyi-recipe site="brewfyi" slug="ethiopian-yirgacheffe"]
 *   [drinkfyi-recipe site="nihonshufyi" slug="daiginjo"]
 */
function drinkfyi_recipe_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'cocktailfyi',
        'slug'  => '',
        'theme' => 'light',
        'style' => 'modern',
        'size'  => 'default',
    ), $atts, 'drinkfyi-recipe');

    if (empty($atts['slug'])) return '<!-- drinkfyi-recipe: slug required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="recipe" data-slug="%s" data-theme="%s" data-style="%s" data-size="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style']),
        esc_attr($atts['size'])
    );
}
add_shortcode('drinkfyi-recipe', 'drinkfyi_recipe_shortcode');

/**
 * Glossary term shortcode.
 *
 * Usage:
 *   [drinkfyi-glossary site="beerfyi" slug="ibu" theme="light"]
 *   [drinkfyi-glossary site="cocktailfyi" slug="dry-shake"]
 *   [drinkfyi-glossary site="vinofyi" slug="tannin"]
 *   [drinkfyi-glossary site="whiskeyfyi" slug="angel-share"]
 *   [drinkfyi-glossary site="teafyi" slug="oxidation"]
 */
function drinkfyi_glossary_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'cocktailfyi',
        'slug'  => '',
        'theme' => 'light',
        'style' => 'modern',
    ), $atts, 'drinkfyi-glossary');

    if (empty($atts['slug'])) return '<!-- drinkfyi-glossary: slug required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="glossary" data-slug="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-glossary', 'drinkfyi_glossary_shortcode');

/**
 * FAQ shortcode.
 *
 * Usage:
 *   [drinkfyi-faq site="vinofyi" slug="red-vs-white-wine" theme="light"]
 *   [drinkfyi-faq site="beerfyi" slug="ales-vs-lagers"]
 *   [drinkfyi-faq site="cocktailfyi" slug="shaken-vs-stirred"]
 *   [drinkfyi-faq site="whiskeyfyi" slug="scotch-vs-bourbon"]
 */
function drinkfyi_faq_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'cocktailfyi',
        'slug'  => '',
        'theme' => 'light',
        'style' => 'modern',
    ), $atts, 'drinkfyi-faq');

    if (empty($atts['slug'])) return '<!-- drinkfyi-faq: slug required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="faq" data-slug="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-faq', 'drinkfyi_faq_shortcode');

/**
 * Food/drink pairing shortcode.
 *
 * Usage:
 *   [drinkfyi-pairing site="vinofyi" food="steak" theme="light"]
 *   [drinkfyi-pairing site="beerfyi" food="pizza"]
 *   [drinkfyi-pairing site="nihonshufyi" food="sashimi"]
 *   [drinkfyi-pairing site="teafyi" food="scones"]
 */
function drinkfyi_pairing_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'vinofyi',
        'food'  => '',
        'theme' => 'light',
        'style' => 'modern',
    ), $atts, 'drinkfyi-pairing');

    if (empty($atts['food'])) return '<!-- drinkfyi-pairing: food required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="pairing" data-food="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['food']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-pairing', 'drinkfyi_pairing_shortcode');

/**
 * Ingredient/component detail shortcode.
 *
 * Usage:
 *   [drinkfyi-ingredient site="cocktailfyi" slug="lime-juice" theme="light"]
 *   [drinkfyi-ingredient site="beerfyi" slug="cascade-hops"]
 *   [drinkfyi-ingredient site="brewfyi" slug="arabica"]
 */
function drinkfyi_ingredient_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'cocktailfyi',
        'slug'  => '',
        'theme' => 'light',
        'style' => 'modern',
    ), $atts, 'drinkfyi-ingredient');

    if (empty($atts['slug'])) return '<!-- drinkfyi-ingredient: slug required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="ingredient" data-slug="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-ingredient', 'drinkfyi_ingredient_shortcode');

/**
 * Guide/article shortcode.
 *
 * Usage:
 *   [drinkfyi-guide site="cocktailfyi" slug="classic-cocktail-families" theme="light"]
 *   [drinkfyi-guide site="vinofyi" slug="how-to-read-a-wine-label"]
 *   [drinkfyi-guide site="brewfyi" slug="coffee-processing-methods"]
 *   [drinkfyi-guide site="nihonshufyi" slug="sake-rice-polishing"]
 */
function drinkfyi_guide_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'cocktailfyi',
        'slug'  => '',
        'theme' => 'light',
        'style' => 'modern',
    ), $atts, 'drinkfyi-guide');

    if (empty($atts['slug'])) return '<!-- drinkfyi-guide: slug required -->';

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="guide" data-slug="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-guide', 'drinkfyi_guide_shortcode');

/**
 * Compare two drinks shortcode.
 *
 * Usage:
 *   [drinkfyi-compare site="cocktailfyi" slug-a="margarita" slug-b="daiquiri"]
 *   [drinkfyi-compare site="vinofyi" slug-a="cabernet-sauvignon" slug-b="merlot"]
 *   [drinkfyi-compare site="whiskeyfyi" slug-a="highland-malt" slug-b="islay-malt"]
 */
function drinkfyi_compare_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'   => 'cocktailfyi',
        'slug-a' => '',
        'slug-b' => '',
        'theme'  => 'light',
        'style'  => 'modern',
    ), $atts, 'drinkfyi-compare');

    if (empty($atts['slug-a']) || empty($atts['slug-b'])) {
        return '<!-- drinkfyi-compare: slug-a and slug-b required -->';
    }

    drinkfyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="compare" data-slug-a="%s" data-slug-b="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug-a']),
        esc_attr($atts['slug-b']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-compare', 'drinkfyi_compare_shortcode');

/**
 * Search widget shortcode.
 *
 * Usage:
 *   [drinkfyi-search site="cocktailfyi" placeholder="Search cocktails..." theme="light"]
 *   [drinkfyi-search site="beerfyi" placeholder="Search beer styles..."]
 */
function drinkfyi_search_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'        => 'cocktailfyi',
        'placeholder' => '',
        'theme'       => 'light',
        'style'       => 'modern',
    ), $atts, 'drinkfyi-search');

    drinkfyi_enqueue_script($atts['site']);

    $placeholder_attr = !empty($atts['placeholder'])
        ? ' data-placeholder="' . esc_attr($atts['placeholder']) . '"'
        : '';

    return sprintf(
        '<div data-%s="search"%s data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        $placeholder_attr,
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('drinkfyi-search', 'drinkfyi_search_shortcode');
