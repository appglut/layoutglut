/**
 * Template picker for Global Settings: a card per template with a live thumbnail, and a Preview
 * popup that shows the template on a mock product / shop / archive page. Previews are drawn in an
 * iframe with the real storefront CSS, so they look exactly like the frontend.
 */
import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Button, Modal, Segmented } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faEye, faCircleCheck } from '@fortawesome/free-solid-svg-icons';
import { __ } from '@wordpress/i18n';

const admin = window.layoutglut_admin || {};

const FILES = [
  { label: __('Sample chapter', 'layoutglut'), ext: 'pdf', group: 'pdf', size: '1.2 MB' },
  { label: __('Workbook', 'layoutglut'), ext: 'docx', group: 'word', size: '340 KB' },
  { label: __('Price list', 'layoutglut'), ext: 'xlsx', group: 'excel', size: '86 KB' },
];

const DEMO = admin.demo_image || '';
// Page Builder values used while drawing a preview (features strip, files heading).
let BUILDER = null;

/**
 * CSS of the Page Builder values: the twin of LayoutGlut_Builder::css().
 * `design` = the rules for the ready-made design pages (each option's `d`), not the storefront rules.
 */
export function builderCss(spec, values, design = false) {
  let css = '';
  (spec || []).forEach((s) => {
    const src = design ? (s.d || {}) : s;
    const value = values[s.key] !== undefined ? values[s.key] : s.default;
    let rules = [];
    if (s.type === 'switch') {
      rules = (value ? src.on : src.off) || [];
    } else if (src.css && src.css.length) {
      const isSet = s.type === 'number' ? (s.min < 0 ? Number(value) >= 0 : Number(value) > 0) : (value !== '' && value !== null && value !== undefined);
      if (isSet) {
        const out = s.map ? (s.map[value] || '') : value;
        if (out !== '') rules = src.css.map((r) => [r[0], String(r[1]).replace(/%s/g, out), r[2]]);
      }
    }
    rules.forEach((r) => { css += r[2] ? `@media${r[2]}{${r[0]}{${r[1]}}}` : `${r[0]}{${r[1]}}`; });
  });
  return css;
}
const photo = (hue, cls = '') => `<img class="mock-img ${cls}" src="${DEMO}" alt="" style="filter:hue-rotate(${hue}deg)">`;

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

const EYE = '<svg class="lg-eye" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2.7 9.3 1.5 11.4a1.2 1.2 0 0 0 0 1.2C2.7 14.7 6.5 19 12 19s9.3-4.3 10.5-6.4a1.2 1.2 0 0 0 0-1.2C21.3 9.3 17.5 5 12 5zm0 11.5a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/></svg>';

function icon(group, ext) {
  return `<span class="lg-icon lg-icon-${group}" aria-hidden="true"><svg viewBox="0 0 32 40" width="28" height="35"><path d="M4 0h17l11 11v25a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z" fill="currentColor"/><path d="M21 0v7a4 4 0 0 0 4 4h7z" fill="#fff" opacity=".45"/></svg><span class="lg-icon-ext">${esc(ext.toUpperCase().slice(0, 4))}</span></span>`;
}

/** Same markup as LayoutGlut_Frontend::section(), with a mock viewer showing the first file. */
function sectionHtml(tpl) {
  const layout = tpl.layout || 'list';
  const items = FILES.map((f, i) => `<li><button type="button" class="lg-file" data-group="${f.group}" data-n="${i + 1}" aria-pressed="${i === 0}">${layout !== 'buttons' ? icon(f.group, f.ext) : ''}<span class="lg-file-main"><span class="lg-file-label">${esc(f.label)}</span><span class="lg-file-meta">${f.ext.toUpperCase()} · ${f.size}</span></span><span class="lg-file-action">${esc(__('Preview', 'layoutglut'))}</span></button></li>`).join('');
  const lines = Array.from({ length: 9 }, (_, i) => `<i style="width:${[92, 86, 95, 70, 88, 93, 60, 90, 78][i]}%"></i>`).join('');
  return `<div class="layoutglut lg-section lg-tpl-${esc(tpl.id)} lg-layout-${layout} lg-mode-inline">
    <h3 class="lg-heading">${esc(__('Preview files', 'layoutglut'))}</h3>
    <ul class="lg-files" role="list">${items}</ul>
    <div class="lg-stage"><div class="lg-viewer"><div class="lg-toolbar"><div class="lg-title">${esc(FILES[0].label)}</div><div class="lg-tools"></div></div>
      <div class="lg-body" style="height:300px;min-height:0"><div class="lg-canvas"><div class="mock-page"><b></b>${lines}</div></div></div></div></div>
  </div>`;
}

/** Same markup as LayoutGlut_Frontend::button(). */
function buttonHtml(tpl) {
  const style = tpl.style || 'button';
  const text = esc(__('Preview', 'layoutglut'));
  const chips = FILES.map((f) => `<span class="lg-chip lg-chip-${f.group}">${f.ext.toUpperCase()}</span>`).join('');
  return `<span class="layoutglut lg-card lg-ctpl-${esc(tpl.id)}"><button type="button" class="lg-btn lg-btn-${style}"${style === 'icon' ? ` aria-label="${text}"` : ''}>${style === 'link' ? '' : EYE}${style === 'icon' ? '' : `<span class="lg-btn-text">${text}</span>`}<span class="lg-count">3</span></button><span class="lg-badge-files">3 ${esc(__('files', 'layoutglut'))}</span><span class="lg-chips">${chips}</span><span class="lg-mini-files">${FILES.map((f) => `<span class="lg-mini-file"><span class="lg-chip lg-chip-${f.group}">${f.ext.toUpperCase()}</span>${esc(f.label)}</span>`).join('')}</span></span>`;
}

/** Same markup as LayoutGlut_Frontend::gallery(): product images and files in one strip. */
function galleryHtml(tpl) {
  const photoLis = [0, 70, 150].map((h, i) => `<li class="lg-li-image"><button type="button" class="lg-thumb lg-thumb-image" data-group="image" data-label="${esc(__('Photo', 'layoutglut'))} ${i + 1}" aria-pressed="${i === 0}">${photo(h)}<span class="lg-thumb-meta">${esc(__('Photo', 'layoutglut'))}</span></button></li>`).join('');
  const fileLis = FILES.map((f) => `<li class="lg-li-file"><button type="button" class="lg-thumb lg-thumb-file" data-group="${f.group}" aria-pressed="false">${icon(f.group, f.ext)}<span class="lg-thumb-label">${esc(f.label)}</span><span class="lg-thumb-meta">${f.ext.toUpperCase()} · ${f.size}</span></button></li>`).join('');
  const items = `<li class="lg-g-group">${esc(__('Photos', 'layoutglut'))}</li>${photoLis}<li class="lg-g-group">${esc(__('Files', 'layoutglut'))}</li>${fileLis}`;
  const chips = FILES.map((f) => `<span class="lg-chip lg-chip-${f.group}">${f.ext.toUpperCase()}</span>`).join('');
  const quick = ((BUILDER && BUILDER.features) || [{ title: __('Instant download', 'layoutglut') }, { title: __('Secure payment', 'layoutglut') }, { title: __('30-day refund', 'layoutglut') }]).slice(0, 3).map((f) => `<li>${esc(f.title)}</li>`).join('');
  return `<div class="layoutglut lg-section lg-gallery lg-gtpl-${esc(tpl.id)} lg-mode-inline">
    <div class="lg-g-badges"><span class="lg-g-badge">6 ${esc(__('files', 'layoutglut'))}</span>${chips}</div>
    <div class="lg-stage"><div class="lg-viewer" data-group="image"><div class="lg-body"><div class="lg-canvas lg-image-wrap">${photo(0, 'lg-image')}</div></div></div>
      <span class="lg-gallery-count">1 / 6</span><div class="lg-gallery-dots">${Array.from({ length: 6 }, (_, i) => `<span class="lg-dot${i === 0 ? ' is-active' : ''}"></span>`).join('')}</div><div class="lg-gallery-nav"><span class="lg-tool">‹</span><span class="lg-tool">›</span></div></div>
    <div class="lg-g-caption"><b class="lg-g-title">${esc(__('Photo', 'layoutglut'))} 1</b><span class="lg-g-meta">${esc(__('Photo', 'layoutglut'))}  ·  1 / 6</span></div>
    <div class="lg-g-actions"><span class="lg-g-act">${esc(__('Full screen', 'layoutglut'))}</span><span class="lg-g-act">${esc(__('Open in new tab', 'layoutglut'))}</span></div>
    <div class="lg-g-progress"><i style="width:17%"></i></div>
    <div class="lg-gallery-tabs"><span class="lg-gtab is-active">${esc(__('All', 'layoutglut'))}</span><span class="lg-gtab">${esc(__('Photos', 'layoutglut'))}</span><span class="lg-gtab">${esc(__('Files', 'layoutglut'))}</span></div>
    <ul class="lg-thumbs" role="list">${items}</ul>
    <ul class="lg-g-quick">${quick}</ul></div>`;
}

/** Realistic demo product used by every preview. */
function demo() {
  const t = (k) => esc(k);
  const title = t(__('The Complete Guide to Product Design', 'layoutglut'));
  const head = `<nav class="mock-crumb">${t(__('Home', 'layoutglut'))} / ${t(__('Ebooks', 'layoutglut'))} / ${t(__('Design', 'layoutglut'))}</nav><span class="onsale">-25%</span><h1 class="product_title">${title}</h1><div class="mock-rating"><span class="mock-stars">★★★★★</span><span>4.8 (1,247 ${t(__('reviews', 'layoutglut'))})</span></div><p class="price"><ins>$29.00</ins> <del>$39.00</del></p>`;
  const buy = `<div class="woocommerce-product-details__short-description"><p>${t(__('A hands-on guide with chapters, worksheets and templates. Preview the sample chapter, the workbook and the price list before you buy.', 'layoutglut'))}</p></div><div class="mock-options"><span class="mock-label">${t(__('Format', 'layoutglut'))}</span><span class="mock-opt on">PDF</span><span class="mock-opt">EPUB</span><span class="mock-opt">${t(__('Bundle', 'layoutglut'))}</span></div><form class="cart"><span class="quantity"><b>−</b><i>1</i><b>+</b></span><button type="button" class="single_add_to_cart_button">${t(__('Add to cart', 'layoutglut'))}</button></form><div class="product_meta mock-meta"><span>SKU: <b>EB-001</b></span><span>${t(__('Category', 'layoutglut'))}: <b>${t(__('Ebooks', 'layoutglut'))}</b></span></div>`;
  const icons = admin.builder_icons || { download: '⬇', lock: '🔒', refresh: '↺', mail: '✉', star: '★', truck: '🚚', shield: '🛡', clock: '⏱' };
  const features = BUILDER && BUILDER.show_features && (BUILDER.features || []).length
    ? `<div class="lg-features">${BUILDER.features.map((f) => `<div class="lg-feature"><span class="lg-ficon">${esc(icons[f.icon] || '★')}</span><div><b>${esc(f.title)}</b><small>${esc(f.text)}</small></div></div>`).join('')}</div>`
    : '';
  const related = [[__('Design Systems Handbook', 'layoutglut'), '$24.00', 40], [__('UX Research Workbook', 'layoutglut'), '$19.00', 110], [__('Brand Guidelines Kit', 'layoutglut'), '$35.00', 190], [__('Pitch Deck Templates', 'layoutglut'), '$15.00', 250]]
    .map((r) => `<div class="mock-related-card">${photo(r[2])}<b>${esc(r[0])}</b><span class="mock-stars">★★★★★</span><span class="mock-rprice">${r[1]}</span></div>`).join('');
  const tabs = `<div class="woocommerce-tabs"><ul class="mock-tabs"><li class="on">${t(__('Description', 'layoutglut'))}</li><li>${t(__('Reviews (1,247)', 'layoutglut'))}</li><li>${t(__('Shipping', 'layoutglut'))}</li></ul><div class="mock-tabbody"><h3>${t(__('What you will learn', 'layoutglut'))}</h3><p>${t(__('Twelve chapters that take you from first sketch to a launched product. Every chapter ends with a worksheet, and the bundle adds editable templates you can use on your next project.', 'layoutglut'))}</p><p>${t(__('The preview files let you read the first chapter, open the workbook and check the price list before you decide.', 'layoutglut'))}</p></div></div>`;
  const body = `${features}${tabs}<section class="related"><h2>${t(__('You might also like', 'layoutglut'))}</h2><div class="mock-related">${related}</div></section>`;
  return { title, head, buy, features, related, tabs, body };
}

/** Same slots as LayoutGlut_Page::print_page(), filled with a realistic demo product. */
function pageDesign(tpl) {
  const t = (k) => esc(k);
  const { title, head, buy, body } = demo();
  let media = '';
  if (tpl.media === 'gallery') {
    media = galleryHtml({ id: tpl.gallery || 'below' });
  } else if (tpl.media === 'image') {
    media = `<div class="woocommerce-product-gallery">${photo(0)}<div class="mock-thumbs">${[0, 70, 150, 220].map((h) => photo(h)).join('')}</div></div>`;
  }
  let files = '';
  if (tpl.files) {
    const items = FILES.map((f, i) => `<li><button type="button" class="lg-file" data-group="${f.group}" data-n="${i + 1}" aria-pressed="false">${icon(f.group, f.ext)}<span class="lg-file-main"><span class="lg-file-label">${esc(f.label)}</span><span class="lg-file-meta">${f.ext.toUpperCase()} · ${f.size}</span></span><span class="lg-file-action">${esc(__('Preview', 'layoutglut'))}</span></button></li>`).join('');
    const layout = ({ classic: 'list', cards: 'grid', tiles: 'grid', pills: 'buttons', hero: 'buttons', chips: 'buttons', bookshelf: 'grid', spotlight: 'grid' })[tpl.files] || 'list';
    files = `<div class="lg-p-files"><div class="layoutglut lg-section lg-p-filesblock lg-tpl-${esc(tpl.files)} lg-layout-${layout} lg-mode-${tpl.mode || 'modal'}">${BUILDER && BUILDER.files_heading === '' ? '' : `<h3 class="lg-heading">${esc(BUILDER ? BUILDER.files_heading : __('Preview files', 'layoutglut'))}</h3>`}<ul class="lg-files" role="list">${items}</ul>${tpl.mode === 'inline' ? '<div class="lg-stage"><div class="lg-viewer"><div class="lg-toolbar"><div class="lg-title">' + esc(FILES[0].label) + '</div><div class="lg-tools"></div></div><div class="lg-body" style="height:240px;min-height:0"><div class="lg-canvas"><div class="mock-page"><b></b><i></i><i></i><i></i><i></i><i></i></div></div></div></div></div>' : ''}</div></div>`;
  }
  const chips = FILES.map((f) => `<span class="lg-chip lg-chip-${f.group}">${f.ext.toUpperCase()}</span>`).join('');
  const bar = tpl.bar ? `<div class="lg-p-bar"><span class="lg-p-bar-title">${title}</span><span class="lg-p-bar-price">$29.00</span><span class="lg-btn lg-btn-button">${t(__('Add to cart', 'layoutglut'))}</span></div>` : '';
  return `<div class="mock-wrap"><div class="layoutglut lg-page lg-ptpl-${esc(tpl.id)} lg-pm-${tpl.media} lg-pf-${tpl.files ? 'files' : 'none'}"><div class="lg-p-head">${head}</div>${media ? `<div class="lg-p-media">${media}</div>` : ''}<div class="lg-p-buy">${buy}</div>${files}<div class="lg-p-body">${body}</div>${bar}<div class="lg-p-facts"><span class="lg-p-fact">3 ${esc(__('preview files', 'layoutglut'))}</span>${chips}</div></div></div>`;
}

function galleryPage(tpl) {
  // The template decides the page orientation: gallery width and side, details beside it or below it.
  const d = demo();
  const o = tpl.orient || 'split';
  return `<div class="mock-wrap mock-gwrap"><div class="mock-product mock-o-${esc(o)}"><div class="mock-gallery">${galleryHtml(tpl)}</div><div class="mock-summary"><div class="lg-p-head">${d.head}</div>${d.buy}</div></div></div>`;
}

/** File section templates: the product page with the section under the buy box. */
function productPage(tpl) {
  const d = demo();
  return `<div class="mock-wrap"><div class="mock-product"><div class="mock-img-wrap"><div class="woocommerce-product-gallery">${photo(0)}<div class="mock-thumbs">${[0, 70, 150, 220].map((h) => photo(h)).join('')}</div></div></div><div class="mock-summary"><div class="lg-p-head">${d.head}</div>${d.buy}</div></div>${sectionHtml(tpl)}${d.body}</div>`;
}

/** Shop and archive: a product grid with the template's button on every card. */
function listPage(tpl, context) {
  const items = [[__('Complete Guide Ebook', 'layoutglut'), '$29.00', '$39.00', 0, true], [__('Sales Templates', 'layoutglut'), '$24.00', '', 80, false], [__('Course Workbook', 'layoutglut'), '$19.00', '', 170, false], [__('Brand Guidelines Kit', 'layoutglut'), '$35.00', '$45.00', 230, true]];
  const cards = items.map((it) => `<li class="product">${it[4] ? '<span class="onsale">-25%</span>' : ''}<div class="mock-thumb">${photo(it[3])}</div><span class="mock-cat">${esc(__('Ebooks', 'layoutglut'))}</span><h2>${esc(it[0])}</h2><span class="mock-stars">★★★★★</span><span class="price"><ins>${it[1]}</ins> ${it[2] ? `<del>${it[2]}</del>` : ''}</span><span class="mock-cart">${esc(__('Add to cart', 'layoutglut'))}</span>${buttonHtml(tpl)}</li>`).join('');
  const isArchive = context === 'archive';
  const title = isArchive ? __('Ebooks', 'layoutglut') : __('Shop', 'layoutglut');
  return `<div class="mock-wrap"><nav class="mock-crumb">${esc(__('Home', 'layoutglut'))} / ${isArchive ? esc(__('Shop', 'layoutglut')) + ' / ' : ''}${esc(title)}</nav>${isArchive ? `<div class="mock-archive-head"><h1 class="mock-title">${esc(title)}</h1><p>${esc(__('Guides, workbooks and templates you can preview before you buy.', 'layoutglut'))}</p></div>` : `<h1 class="mock-title">${esc(title)}</h1>`}<div class="mock-toolbar"><span>${esc(__('Showing 1–4 of 24 results', 'layoutglut'))}</span><span class="mock-sort">${esc(__('Default sorting', 'layoutglut'))} ▾</span></div><ul class="products">${cards}</ul></div>`;
}

const MOCK_CSS = `
*{box-sizing:border-box}
body{margin:0;font:15px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#1f2937;background:#fff}
h1,h2,h3{line-height:1.25}
.mock-wrap{padding:26px 32px;max-width:1040px;margin:0 auto}
.mock-img{display:block;width:100%;height:100%;object-fit:cover}
.mock-crumb{font-size:12px;color:#9ca3af;margin:0 0 8px}
.lg-p-head{position:relative}.onsale{position:absolute;top:-4px;right:0;background:#ef4444;color:#fff;font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px}
.product_title{margin:0 0 6px;font-size:28px}
.mock-rating{display:flex;gap:8px;align-items:center;font-size:13px;color:#6b7280}.mock-stars{color:#f59e0b;letter-spacing:1px}
.price{margin:8px 0 0;font-size:26px;font-weight:700;color:#047857}.price del{font-size:16px;font-weight:400;color:#9ca3af}.price ins{text-decoration:none}
.woocommerce-product-details__short-description p{margin:0 0 12px;color:#4b5563}
.mock-options{display:flex;gap:8px;align-items:center;margin:4px 0 14px;flex-wrap:wrap}.mock-label{font-size:13px;font-weight:600;margin-right:4px}
.mock-opt{padding:5px 14px;border:1px solid #d1d5db;border-radius:6px;font-size:13px}.mock-opt.on{border-color:#4f46e5;background:#eef2ff;color:#4338ca;font-weight:600}
form.cart{display:flex;gap:10px;align-items:center;margin:0 0 14px}
.quantity{display:inline-flex;border:1px solid #d1d5db;border-radius:8px;overflow:hidden}.quantity b,.quantity i{font-style:normal;font-weight:400;padding:8px 12px}.quantity b{background:#f3f4f6;color:#6b7280}
.single_add_to_cart_button{border:0;background:#111827;color:#fff;font:600 14px/1 inherit;padding:12px 24px;border-radius:8px}
.mock-meta{display:flex;gap:18px;font-size:12px;color:#6b7280;flex-wrap:wrap}.mock-meta b{color:#374151}
.woocommerce-product-gallery{position:relative}.woocommerce-product-gallery>.mock-img{aspect-ratio:1;border-radius:10px}
.mock-thumbs{display:flex;gap:8px;margin-top:8px}.mock-thumbs .mock-img{width:64px;height:64px;border-radius:8px;border:1px solid #e5e7eb}
.mock-tabs{display:flex;gap:4px;list-style:none;margin:0;padding:0;border-bottom:1px solid #e5e7eb}.mock-tabs li{padding:9px 16px;font-size:14px;color:#6b7280;border:1px solid transparent;border-bottom:0;border-radius:8px 8px 0 0}.mock-tabs li.on{color:#111827;font-weight:600;border-color:#e5e7eb;background:#fff;margin-bottom:-1px}
.mock-tabbody{padding:16px 2px}.mock-tabbody h3{margin:0 0 6px;font-size:17px}.mock-tabbody p{margin:0 0 10px;color:#4b5563}
.mock-features{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:8px 0 22px}
.mock-feature{display:flex;gap:10px;align-items:center;padding:12px;border:1px solid #e5e7eb;border-radius:10px;background:#fafafa}.mock-feature b{display:block;font-size:13px}.mock-feature small{color:#6b7280;font-size:11px;line-height:1.3;display:block}.mock-ficon{flex:none;width:32px;height:32px;border-radius:8px;background:#fde0eb;color:#e0185f;display:inline-flex;align-items:center;justify-content:center;font-size:15px}
.related h2{font-size:19px;margin:0 0 12px}.mock-related{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.mock-related-card{display:flex;flex-direction:column;gap:4px;font-size:13px}.mock-related-card .mock-img{aspect-ratio:1;border-radius:8px;margin-bottom:4px}.mock-related-card .mock-stars{font-size:11px}.mock-rprice{font-weight:700;color:#047857}
.mock-product{display:flex;gap:32px;margin-bottom:8px}.mock-img-wrap{flex:0 0 42%;aspect-ratio:1;border-radius:10px;overflow:hidden}.mock-summary{flex:1}.mock-summary h1{margin:0 0 6px;font-size:26px}
.mock-text{height:10px;background:#eef0f5;border-radius:5px;margin:0 0 8px}.mock-text.short{width:60%}
.mock-cart{display:inline-block;margin:8px 0;padding:8px 16px;background:#111827;color:#fff;border-radius:6px;font-size:13px;font-weight:600}
.mock-title{margin:0 0 4px;font-size:26px}.mock-crumb2{margin:0 0 18px;color:#6b7280;font-size:13px}
ul.products{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
li.product{position:relative;text-align:center}li.product h2{font-size:15px}
.mock-thumb{aspect-ratio:1;border-radius:8px;overflow:hidden}
.mock-cat{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-top:8px}
li.product .onsale{top:8px;right:auto;left:8px;z-index:2}li.product .price{display:block;font-size:15px;margin:2px 0 6px}li.product h2{margin:2px 0 0}
li.product .mock-stars{display:block;font-size:12px}
.mock-toolbar{display:flex;justify-content:space-between;align-items:center;margin:10px 0 16px;font-size:13px;color:#6b7280}.mock-sort{border:1px solid #d1d5db;border-radius:6px;padding:5px 12px}
.mock-archive-head{padding:18px 22px;margin-bottom:6px;border-radius:12px;background:#f6f7fb}.mock-archive-head p{margin:0;color:#6b7280}
.mock-product .lg-p-head{margin-bottom:8px}
.mock-page{width:62%;margin:18px auto;background:#fff;box-shadow:0 2px 8px rgba(15,23,42,.15);padding:22px 26px;display:flex;flex-direction:column;gap:9px}
.mock-page b{height:14px;width:55%;background:#c7cbe0;border-radius:4px;margin-bottom:6px}.mock-page i{height:7px;background:#e5e7eb;border-radius:4px}
.mock-gallery{flex:0 0 46%;min-width:0}
.mock-gwrap{padding:20px 22px}
.mock-o-split .mock-gallery{flex:0 0 48%}.mock-o-narrow .mock-gallery{flex:0 0 38%}.mock-o-wide .mock-gallery{flex:0 0 62%}
.mock-o-mirror,.mock-o-mirror-wide,.mock-o-mirror-narrow{flex-direction:row-reverse}
.mock-o-mirror .mock-gallery{flex:0 0 48%}.mock-o-mirror-wide .mock-gallery{flex:0 0 62%}.mock-o-mirror-narrow .mock-gallery{flex:0 0 38%}
.mock-o-top,.mock-o-center{flex-direction:column}.mock-o-top .mock-gallery{flex:none;width:100%}.mock-o-center .mock-gallery{flex:none;width:68%;margin:0 auto}.mock-o-center .mock-summary{text-align:center}.mock-o-center .mock-options,.mock-o-center form.cart,.mock-o-center .mock-rating,.mock-o-center .mock-meta{justify-content:center}
.mock-o-top .mock-summary{display:grid;grid-template-columns:1fr 1fr;gap:0 28px}.mock-o-top .lg-p-head{grid-row:1/span 2}.mock-gwrap .product_title{font-size:22px}.mock-gwrap .price{font-size:20px}
.lg-gallery-nav .lg-tool{opacity:1;font-size:20px}
.lg-p-bar{position:static!important}
.lg-thumb .mock-img{width:100%;height:100%}
.lg-image-wrap .lg-image{max-width:100%;max-height:100%;width:100%;height:100%;object-fit:cover}
@media(max-width:600px){.mock-wrap{padding:16px}.mock-product{flex-direction:column;gap:14px}ul.products{grid-template-columns:repeat(2,1fr);gap:14px}.mock-features,.mock-related{grid-template-columns:repeat(2,1fr)}}
`;

export function previewDoc(tpl, context, builder = null, spec = null) {
  BUILDER = builder;
  const links = (admin.preview_css || []).map((u) => `<link rel="stylesheet" href="${esc(u)}">`).join('');
  const body = context === 'page' ? pageDesign(tpl) : context === 'product' ? productPage(tpl) : (context === 'gallery' ? galleryPage(tpl) : listPage(tpl, context));
  const custom = builder && spec ? builderCss(spec, builder) : '';
  BUILDER = null;
  return `<!doctype html><html><head><meta charset="utf-8">${links}<style>${MOCK_CSS}${admin.preview_vars || ''}</style><style>${custom}</style></head><body>${body}</body></html>`;
}

function Frame({ tpl, context, height, scale = 1, width = 1040, fit = false }) {
  const doc = useMemo(() => (tpl.design ? '' : previewDoc(tpl, context)), [tpl.id, context, tpl.design]);
  const box = useRef(null);
  const [fitScale, setFitScale] = useState(scale);
  // Thumbnails render only when they scroll into view: twenty full pages at once would freeze the admin.
  const [shown, setShown] = useState(!fit);
  useEffect(() => {
    if (!fit || !box.current) return undefined;
    const update = () => { if (box.current.clientWidth) setFitScale(box.current.clientWidth / width); };
    update();
    const ro = new ResizeObserver(update);
    ro.observe(box.current);
    let io;
    if ('IntersectionObserver' in window) {
      io = new IntersectionObserver((entries) => { if (entries.some((e) => e.isIntersecting)) { setShown(true); io.disconnect(); } }, { rootMargin: '300px' });
      io.observe(box.current);
    } else {
      setShown(true);
    }
    return () => { ro.disconnect(); if (io) io.disconnect(); };
  }, [fit, width]);
  const k = fit ? fitScale : scale;
  return (
    <div className="lg-tpl-frame" ref={box} style={{ height: height * k, overflow: 'hidden', background: '#f6f7fb' }}>
      {shown && (
        <iframe
          title={tpl.name}
          {...(tpl.design ? { src: tpl.design } : { srcDoc: doc })}
          loading="lazy"
          scrolling={fit ? 'no' : undefined}
          tabIndex={fit ? -1 : 0}
          style={{ width, height, border: 0, transform: `scale(${k})`, transformOrigin: '0 0', pointerEvents: fit ? 'none' : 'auto', display: 'block' }}
        />
      )}
    </div>
  );
}

export default function TemplatePicker({ field, value, onChange }) {
  const templates = field.templates || [];
  const context = field.context || 'product';
  const [open, setOpen] = useState(null);
  const [device, setDevice] = useState('desktop');
  const current = templates.find((t) => t.id === open);
  const widths = { desktop: 1048, tablet: 768, mobile: 390 };
  const thumbH = context === 'page' ? 1500 : (context === 'product' ? 1500 : (context === 'gallery' ? 1300 : 760));

  return (
    <div className="lg-tpl-picker">
      <div className="lg-tpl-grid">
        {templates.map((tpl) => (
          <div key={tpl.id} className={'lg-tpl-card' + (value === tpl.id ? ' is-active' : '')}>
            <button type="button" className="lg-tpl-thumb" onClick={() => onChange(tpl.id)} aria-pressed={value === tpl.id}>
              <Frame tpl={tpl} context={context} height={tpl.design ? 760 : (context === 'gallery' ? 900 : thumbH * 0.85)} width={tpl.design ? 1180 : (context === 'gallery' ? 860 : 1040)} fit />
              {value === tpl.id && <span className="lg-tpl-check"><FontAwesomeIcon icon={faCircleCheck} /> {__('In use', 'layoutglut')}</span>}
            </button>
            <div className="lg-tpl-meta">
              <strong>{tpl.name}</strong>
              {tpl.badge && <span className="lg-pro-mini on">{tpl.badge}</span>}
              <p>{tpl.desc}</p>
              <div className="lg-tpl-actions">
                <Button size="small" icon={<FontAwesomeIcon icon={faEye} />} onClick={() => setOpen(tpl.id)}>{__('Preview', 'layoutglut')}</Button>
                <Button size="small" type={value === tpl.id ? 'default' : 'primary'} disabled={value === tpl.id} onClick={() => onChange(tpl.id)}>
                  {value === tpl.id ? __('Selected', 'layoutglut') : __('Use', 'layoutglut')}
                </Button>
              </div>
            </div>
          </div>
        ))}
      </div>

      <Modal
        open={!!current}
        onCancel={() => setOpen(null)}
        width={(widths[device] || 1048) + 52}
        style={{ maxWidth: 'calc(100vw - 24px)' }}
        title={current ? current.name : ''}
        destroyOnClose
        footer={current ? [
          <Segmented key="d" value={device} onChange={setDevice} options={[{ label: __('Desktop', 'layoutglut'), value: 'desktop' }, { label: __('Tablet', 'layoutglut'), value: 'tablet' }, { label: __('Mobile', 'layoutglut'), value: 'mobile' }]} style={{ float: 'left' }} />,
          <Button key="c" onClick={() => setOpen(null)}>{__('Close', 'layoutglut')}</Button>,
          <Button key="u" type="primary" disabled={value === current.id} onClick={() => { onChange(current.id); setOpen(null); }}>
            {value === current.id ? __('Selected', 'layoutglut') : __('Use this template', 'layoutglut')}
          </Button>,
        ] : null}
      >
        {current && <p className="lg-muted" style={{ marginTop: 0 }}>{current.desc} {__('Remember to save settings after choosing.', 'layoutglut')}</p>}
        {current && <Frame tpl={current} context={context} height={current.design ? 640 : (context === 'gallery' ? 860 : (context === 'shop' || context === 'archive' ? 620 : 760))} width={context === 'gallery' && !current.design ? (device === 'desktop' ? 900 : 390) : widths[device]} />}
      </Modal>
    </div>
  );
}
