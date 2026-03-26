=== FYIPedia Drink Embed ===
Contributors: fyipedia
Tags: cocktail, wine, beer, whiskey, tea, sake, coffee, embed, widget, beverage
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Embed Beverage FYI widgets — cocktail recipes, wine pairings, beer styles, coffee guides, whiskey profiles, tea varieties, and sake grades.

== Description ==

FYIPedia Drink Embed adds shortcodes and oEmbed support for the entire Beverage FYI family of sites:

* **CocktailFYI** — 636 cocktail recipes, ABV, calories, flavor profiles, glassware
* **VinoFYI** — Wines, grape varieties, regions, wineries, food pairings
* **BeerFYI** — 112 BJCP beer styles, hops, malts, yeast profiles
* **BrewFYI** — 72 coffee varieties, 21 brew methods, roasting guides
* **WhiskeyFYI** — 80 whiskey expressions, distilleries, 13 regions
* **TeaFYI** — 60 tea varieties, teaware, brewing temperature guides
* **NihonshuFYI** — 80 sake grades, rice varieties, 50 breweries

**Features:**

* Zero configuration — paste any Beverage FYI URL to auto-embed via oEmbed
* 8 shortcodes for granular widget control
* 4 themes: light, dark, sepia, auto (follows visitor's OS preference)
* 2 styles: modern, classic
* 3 sizes: compact (280px), default (420px), large (720px)
* Shadow DOM isolation — your CSS won't break the widgets
* IntersectionObserver lazy loading — widgets load only when scrolled into view
* Rich snippet injection — DefinedTerm and FAQPage JSON-LD added to host page

**oEmbed (URL paste — no shortcode needed):**

Simply paste any Beverage FYI URL on its own line in the block editor:

`https://cocktailfyi.com/cocktails/margarita/`
`https://vinofyi.com/wines/chateau-margaux/`
`https://beerfyi.com/styles/american-ipa/`

**Shortcodes:**

Recipe / detail card:
`[drinkfyi-recipe site="cocktailfyi" slug="margarita" theme="light" style="modern"]`

Glossary term:
`[drinkfyi-glossary site="beerfyi" slug="ibu"]`

FAQ:
`[drinkfyi-faq site="vinofyi" slug="red-vs-white-wine"]`

Food pairing:
`[drinkfyi-pairing site="vinofyi" food="steak"]`

Ingredient detail:
`[drinkfyi-ingredient site="cocktailfyi" slug="lime-juice"]`

Guide / article:
`[drinkfyi-guide site="brewfyi" slug="coffee-processing-methods"]`

Side-by-side compare:
`[drinkfyi-compare site="cocktailfyi" slug-a="margarita" slug-b="daiquiri"]`

Search widget:
`[drinkfyi-search site="beerfyi" placeholder="Search beer styles..."]`

== Installation ==

= Automatic installation =

1. Log in to your WordPress admin panel.
2. Navigate to **Plugins > Add New**.
3. Search for "FYIPedia Drink Embed".
4. Click **Install Now**, then **Activate**.

= Manual installation =

1. Download the plugin ZIP from the [GitHub releases page](https://github.com/fyipedia/fyipedia-drink-embed-wp/releases).
2. Go to **Plugins > Add New > Upload Plugin**.
3. Upload the ZIP and click **Install Now**, then **Activate**.

= No configuration required =

The plugin is ready to use immediately after activation. No API keys, no settings page.

== Usage ==

= oEmbed (easiest) =

In the Gutenberg block editor, add a paragraph block and paste a Beverage FYI URL on its own line:

`https://cocktailfyi.com/cocktails/margarita/`

WordPress will automatically fetch the oEmbed and display the widget.

= Shortcodes =

**Common attributes:**

| Attribute | Values | Default | Description |
|-----------|--------|---------|-------------|
| `site` | cocktailfyi, vinofyi, beerfyi, brewfyi, whiskeyfyi, teafyi, nihonshufyi | cocktailfyi | Which Beverage FYI site |
| `slug` | string | (required) | URL slug of the item |
| `theme` | light, dark, sepia, auto | light | Color theme |
| `style` | modern, classic | modern | Visual style |
| `size` | compact, default, large | default | Widget width (recipe only) |

**[drinkfyi-recipe]** — Full recipe or detail card

`[drinkfyi-recipe site="cocktailfyi" slug="margarita"]`
`[drinkfyi-recipe site="beerfyi" slug="american-ipa" theme="dark"]`
`[drinkfyi-recipe site="nihonshufyi" slug="daiginjo" style="classic" size="large"]`

**[drinkfyi-glossary]** — Inline glossary term definition

`[drinkfyi-glossary site="beerfyi" slug="ibu"]`
`[drinkfyi-glossary site="cocktailfyi" slug="dry-shake"]`
`[drinkfyi-glossary site="whiskeyfyi" slug="angel-share"]`

**[drinkfyi-faq]** — FAQ accordion

`[drinkfyi-faq site="vinofyi" slug="red-vs-white-wine"]`
`[drinkfyi-faq site="beerfyi" slug="ales-vs-lagers"]`

**[drinkfyi-pairing]** — Food & drink pairing suggestions

`[drinkfyi-pairing site="vinofyi" food="steak"]`
`[drinkfyi-pairing site="nihonshufyi" food="sashimi"]`
`[drinkfyi-pairing site="teafyi" food="scones"]`

**[drinkfyi-ingredient]** — Ingredient detail card

`[drinkfyi-ingredient site="cocktailfyi" slug="lime-juice"]`
`[drinkfyi-ingredient site="beerfyi" slug="cascade-hops"]`
`[drinkfyi-ingredient site="brewfyi" slug="arabica"]`

**[drinkfyi-guide]** — Guide or educational article

`[drinkfyi-guide site="cocktailfyi" slug="classic-cocktail-families"]`
`[drinkfyi-guide site="vinofyi" slug="how-to-read-a-wine-label"]`
`[drinkfyi-guide site="brewfyi" slug="coffee-processing-methods"]`
`[drinkfyi-guide site="nihonshufyi" slug="sake-rice-polishing"]`

**[drinkfyi-compare]** — Side-by-side comparison

`[drinkfyi-compare site="cocktailfyi" slug-a="margarita" slug-b="daiquiri"]`
`[drinkfyi-compare site="vinofyi" slug-a="cabernet-sauvignon" slug-b="merlot"]`
`[drinkfyi-compare site="whiskeyfyi" slug-a="highland-malt" slug-b="islay-malt"]`

**[drinkfyi-search]** — Live search widget

`[drinkfyi-search site="cocktailfyi"]`
`[drinkfyi-search site="beerfyi" placeholder="Search beer styles..." theme="dark"]`

== Frequently Asked Questions ==

= Do I need API keys? =

No. All Beverage FYI APIs are free and require no authentication.

= Will the widgets slow down my site? =

No. Scripts load with `async`/`defer` and widgets use IntersectionObserver to load only when they scroll into view.

= Can I use multiple sites on the same page? =

Yes. Each site's script is loaded separately and only once, even if you use multiple shortcodes from the same site.

= Are the widgets mobile-responsive? =

Yes. All widgets are responsive and adapt to the container width. Use `size="compact"` for narrow sidebars.

= What is the "auto" theme? =

The `auto` theme detects the visitor's OS dark/light preference via `prefers-color-scheme` and switches automatically. It also listens for real-time changes.

= Do the widgets add structured data to my page? =

Yes. Glossary widgets inject `DefinedTerm` JSON-LD and FAQ widgets inject `FAQPage` JSON-LD, which can improve your page's rich snippet eligibility in search results.

= Where can I find valid slugs? =

Browse any Beverage FYI site and copy the URL slug from the address bar:
- https://cocktailfyi.com/cocktails/**margarita**/
- https://beerfyi.com/styles/**american-ipa**/

= Can I use the classic editor? =

Yes. All shortcodes work in both the Classic Editor and Gutenberg block editor.

== Screenshots ==

1. Cocktail recipe widget (light theme, modern style)
2. Wine glossary widget (dark theme)
3. Beer FAQ widget (sepia theme)
4. Food pairing widget for VinoFYI
5. Side-by-side cocktail comparison widget

== Changelog ==

= 1.0.0 =
* Initial release
* oEmbed support for all 7 Beverage FYI domains
* 8 shortcodes: drinkfyi-recipe, drinkfyi-glossary, drinkfyi-faq, drinkfyi-pairing, drinkfyi-ingredient, drinkfyi-guide, drinkfyi-compare, drinkfyi-search
* 4 themes: light, dark, sepia, auto
* 2 styles: modern, classic
* 3 sizes: compact, default, large

== Upgrade Notice ==

= 1.0.0 =
Initial release.
