# Extending LayoutGlut

LayoutGlut exposes PHP hooks and two JavaScript APIs so add-ons (LayoutGlut Pro first) can add file
renderers, settings, admin pages and data without editing the free plugin. API version:
`LAYOUTGLUT_EXTEND_API` = 1.

## 1. Boot

```php
add_action( 'layoutglut_loaded', function ( $api ) {
	if ( $api < 1 ) { return; }
	// register hooks…
} );
```

`layoutglut_is_pro_enabled()` is true when `LAYOUTGLUT_PRO_VERSION` is defined (filter `layoutglut_is_pro_enabled`).

## 2. Files and renderers (PHP)

A product's preview files are stored in the `_layoutglut_files` meta (see `LayoutGlut_Files`). For each
file the viewer receives a **payload**: `key, label, ext, group, size, renderer, url, open_url` plus
anything a filter adds. A payload without `url` is not shown.

| Hook | Use |
|---|---|
| `layoutglut_file_extensions` | extension → group map (`pdf, word, excel, powerpoint, image, video, audio, text`) |
| `layoutglut_file_renderer` ( $renderer, $file, $product ) | choose the renderer of a file (free: `google`, `image`, `video`, `audio`) |
| `layoutglut_file_payload` ( $payload, $file, $product ) | change the payload (Pro: signed `url`, `limit`, `watermark`, `protect`, `download`) |
| `layoutglut_viewer_files` ( $files, $product ) | add or remove files for a product |
| `layoutglut_viewer_response` ( $response, $product ) | add data to the viewer response (Pro: `pro.buybox`, access) |
| `layoutglut_file_is_protected` ( $bool, $url, $path ) | whether a file must not be handed out by URL |
| `layoutglut_site_is_public` | whether Google can reach the site |
| `layoutglut_show_preview` ( $show, $product_id, $where ) | show on `product` / `shop` |
| `layoutglut_section_html`, `layoutglut_button_html` | change the printed HTML |
| `layoutglut_templates` ( $templates, $context ) | add design templates for `product` / `shop` / `archive`. Product: `{ id, name, desc, layout, mode, badge? }`; cards: `{ id, name, desc, style, badge? }`. Style them with `.lg-tpl-{id}` / `.lg-ctpl-{id}` |
| `layoutglut_template` ( $id, $context, $product_id ) | choose the template for a place and product (Pro: per-product templates) |
| `layoutglut_preview_css` ( $urls ) | stylesheets loaded into the admin template previews (add your template CSS) |
| `layoutglut_enqueue_viewer` (action) | enqueue renderer scripts (depend on `layoutglut-viewer`) |

`$file` (resolved) has the local `path` — never send it to the browser.

## 3. Viewer API (storefront JS)

`assets/frontend/viewer.js` defines `window.LayoutGlutViewer`:

```js
(window.layoutglutViewerReady = window.layoutglutViewerReady || []).push((viewer) => {
  viewer.registerRenderer('my-renderer', async ({ el, file, product, response, viewer }) => {
    viewer.setLoading(true);
    const res = await fetch(file.url, { credentials: 'same-origin' });
    el.textContent = await res.text();
    viewer.setLoading(false);
    return () => { /* cleanup when another file opens */ };
  });
});
```

The `viewer` a renderer gets is scoped to its file: after another file opens, its calls do nothing.
Members: `setLoading(bool)`, `showError(msg)`, `watchSlow(reloadFn)`, `addTool(node, prepend)`,
`after` (notes area under the viewer), `alive()`, `root`, `canvas`.

Other API: `on(event, cb)` with `response`, `mount`, `unmount`, `open`, `close`; `open(productId, key)`;
`close()`; `fetchProduct(productId, force)`; helpers `el`, `iconButton`, `icons`.

Any element with `data-layoutglut-open="modal" data-layoutglut-product="ID"` (optional
`data-layoutglut-file="key"`) opens the popup.

## 4. Settings (PHP only)

Global Settings is drawn from a schema; add a tab with PHP only:

```php
add_filter( 'layoutglut_settings_defaults', fn( $d ) => $d + array( 'my_option' => true ) );
add_filter( 'layoutglut_settings_schema', function ( $schema ) {
	$schema[] = array( 'key' => 'my_tab', 'label' => 'My tab', 'icon' => 'sliders', 'pro' => true, 'sections' => array(
		array( 'title' => 'Section', 'fields' => array(
			array( 'key' => 'my_option', 'type' => 'switch', 'label' => 'Do something', 'default' => true, 'help' => '…', 'show_if' => array( 'other_key' => true ) ),
		) ),
	) );
	return $schema;
} );
```

Field types: `switch, text, textarea, css, number (min, max), color, select, radio, checkboxes,
multiselect, tags` (options: `[{ value, label }]`). Values are sanitised by type. Read with
`LayoutGlut_Settings::get( 'my_option' )`. Icons: `box, store, eye, palette, sliders, lock, shield,
user, file, star`.

## 5. Admin app (JS)

Admin pages use the same shell as FormGlut. `window.layoutglut` offers `hooks` (wp.hooks), `React`,
`ReactDOM`, `antd`, `FontAwesomeIcon`, `i18n`, `components` (`Header`, `PageTitle`, `FieldInput`),
`utils.api` (`api.request(action, data)` sends the `layoutglut_admin` nonce), `isPro()`.

| JS filter | Use |
|---|---|
| `layoutglut.adminPages` | `{ pageKey: Component }` |
| `layoutglut.navMenu.items` | header tabs and side menu items `{ key, label, icon, href, pro }` |
| `layoutglut.files.columns` | columns of the Preview Files table |
| `layoutglut.tools.cards` | extra cards (components) on Tools |
| `layoutglut.settings.fieldTypes` | `{ type: Component({ field, value, onChange }) }` |

PHP: `layoutglut_admin_pages` (slug → page key), `layoutglut_admin_menu` (add submenu pages, callback
`LayoutGlut_Admin::get_instance()->render_app`), `layoutglut_admin_enqueue_scripts`,
`layoutglut_module_script_handles`, `layoutglut_admin_localize_data`, `layoutglut_admin_product_row`,
`layoutglut_system_status`, `layoutglut_pro_url`, `layoutglut_show_pro_features_menu`.

## 6. Product box

`layoutglut_metabox_after` ( $product ) prints more fields in the File Preview box;
`layoutglut_metabox_save` ( $product_id ) runs after the box was saved (nonce already checked).
`layoutglut_save_items` filters the stored items. `layoutglut_deleted_all` runs after Tools › Delete all.

## Build

```
npm install
npm run build   # admin app → resources/
```

The storefront viewer (`assets/frontend`) and the product box (`assets/admin`) are plain JS and need no build.
