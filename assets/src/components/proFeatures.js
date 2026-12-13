import { __ } from '@wordpress/i18n';
import {
  faFilePdf, faFileWord, faFileExcel, faShieldHalved, faDroplet, faScissors, faUserCheck, faChartLine,
  faLock, faBagShopping, faFileLines, faLink, faSwatchbook, faMagnifyingGlass, faFilm,
} from '@fortawesome/free-solid-svg-icons';

/** What LayoutGlut Pro adds — shown only on the separate Pro Features page. */
export const PRO_FEATURES = [
  { icon: faSwatchbook, tag: 'templates', title: __('15 more design templates', 'layoutglut'), desc: __('15 extra templates each for the product page, shop page and archive pages (dark, tabs, timeline, bookshelf, image overlay, file-type chips and more), plus a different template per product.', 'layoutglut') },
  { icon: faMagnifyingGlass, tag: 'search', title: __('Search inside PDFs', 'layoutglut'), desc: __('Find text in a PDF with highlighted matches and next / previous jumps.', 'layoutglut') },
  { icon: faFilm, tag: 'media', title: __('Video & audio clip limits', 'layoutglut'), desc: __('Play only the first seconds to visitors who have not bought, then show the buy box.', 'layoutglut') },
  { icon: faFilePdf, tag: 'pdf', title: __('PDF.js viewer', 'layoutglut'), desc: __('Fast on-site PDF viewer with page thumbnails, zoom, fit to width, page jump and full screen. Works on local and private sites.', 'layoutglut') },
  { icon: faFileWord, tag: 'word', title: __('Rich Word preview', 'layoutglut'), desc: __('DOCX files rendered in the page with fonts, headings, tables, images, headers and footers — no Google, no upload to third parties.', 'layoutglut') },
  { icon: faFileExcel, tag: 'excel', title: __('Rich Excel preview', 'layoutglut'), desc: __('XLSX, XLS, ODS and CSV as real spreadsheets: sheet tabs, cell colors, fonts, borders, merged cells, column widths and frozen headers.', 'layoutglut') },
  { icon: faFileLines, tag: 'text', title: __('Text & code preview', 'layoutglut'), desc: __('TXT, Markdown, JSON and XML shown on-site, also from protected folders.', 'layoutglut') },
  { icon: faLock, tag: 'secure', title: __('Secure file delivery', 'layoutglut'), desc: __('Files are streamed through signed, expiring links. Files in the protected WooCommerce folder can be previewed without exposing their URL.', 'layoutglut') },
  { icon: faScissors, tag: 'limit', title: __('Preview limits', 'layoutglut'), desc: __('Show only the first pages of a PDF or Word file, or the first rows of a sheet, to visitors who have not bought the product — with separate limits for logged-in visitors.', 'layoutglut') },
  { icon: faBagShopping, tag: 'cta', title: __('Buy box in the viewer', 'layoutglut'), desc: __('A "Buy to read the rest" card with price and add to cart button at the end of a limited preview.', 'layoutglut') },
  { icon: faDroplet, tag: 'watermark', title: __('Watermarks', 'layoutglut'), desc: __('Text watermark over every page with the site name, customer name or email and date.', 'layoutglut') },
  { icon: faShieldHalved, tag: 'protect', title: __('Copy & print protection', 'layoutglut'), desc: __('Block right click, text selection, printing and saving in the viewer.', 'layoutglut') },
  { icon: faUserCheck, tag: 'access', title: __('Access rules', 'layoutglut'), desc: __('Full previews for buyers and chosen roles; strict mode shows paid files to buyers only. Preview buttons in My Account › Downloads.', 'layoutglut') },
  { icon: faChartLine, tag: 'stats', title: __('Preview analytics', 'layoutglut'), desc: __('How often each product\'s files are opened, shown in the Preview Files table.', 'layoutglut') },
  { icon: faLink, tag: 'remote', title: __('Remote files', 'layoutglut'), desc: __('Files on other servers (S3, CDN) previewed through the secure proxy, so CORS is never a problem.', 'layoutglut') },
];

