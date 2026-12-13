import React from 'react';
import { Button } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCheck, faXmark, faStar } from '@fortawesome/free-solid-svg-icons';
import { __ } from '@wordpress/i18n';
import Header, { PageTitle } from '../components/Header';
import { PRO_FEATURES } from '../components/proFeatures';
import { _proUrl } from '../components/adminData';

const yes = <FontAwesomeIcon icon={faCheck} className="lg-c-ok" />;
const no = <FontAwesomeIcon icon={faXmark} className="lg-muted" />;

const COMPARE = [
  [__('PDF preview', 'layoutglut'), __('Browser PDF viewer', 'layoutglut'), __('PDF.js on your site — thumbnails, zoom, page jump, search', 'layoutglut')],
  [__('Word (DOCX) preview', 'layoutglut'), __('On-site, basic formatting', 'layoutglut'), __('Rich on-site rendering: fonts, headers, footers, page layout', 'layoutglut')],
  [__('Excel (XLS/XLSX/CSV) preview', 'layoutglut'), __('On-site table with sheet tabs', 'layoutglut'), __('Spreadsheet view with styles, merged cells, frozen headers', 'layoutglut')],
  [__('Design templates (product, shop, archive)', 'layoutglut'), __('5 each', 'layoutglut'), __('20 each, plus per-product templates', 'layoutglut')],
  [__('PowerPoint preview', 'layoutglut'), __('Google Docs viewer', 'layoutglut'), __('Google Docs viewer (public files)', 'layoutglut')],
  [__('Images, video, audio', 'layoutglut'), yes, yes],
  [__('Page designs, Page Builder, shop & archive buttons, popup', 'layoutglut'), yes, yes],
  [__('Shortcode, block themes and classic themes', 'layoutglut'), yes, yes],
  [__('Works on local / private sites', 'layoutglut'), __('All except PowerPoint and old DOC', 'layoutglut'), yes],
  [__('Video / audio clip limits', 'layoutglut'), no, yes],
  [__('Preview files in the protected WooCommerce folder', 'layoutglut'), no, yes],
  [__('Signed, expiring file links', 'layoutglut'), no, yes],
  [__('Page / row limits for non-buyers', 'layoutglut'), no, yes],
  [__('Buy box at the end of the preview', 'layoutglut'), no, yes],
  [__('Watermark', 'layoutglut'), no, yes],
  [__('Block copy, print and right click', 'layoutglut'), no, yes],
  [__('Buyer and role access rules, strict mode', 'layoutglut'), no, yes],
  [__('Preview in My Account › Downloads', 'layoutglut'), no, yes],
  [__('Preview analytics', 'layoutglut'), no, yes],
];

export default function ProFeaturesPage() {
  return (
    <div className="lg-app">
      <Header />
      <main className="lg-main">
        <div className="lg-pro-hero">
          <span className="lg-lock-badge"><FontAwesomeIcon icon={faStar} /> LayoutGlut Pro</span>
          <h1>{__('Rich, secure previews that sell your files', 'layoutglut')}</h1>
          <p>{__('Render PDF, Word and Excel files on your own site, protect them, and show just enough to make customers buy.', 'layoutglut')}</p>
          <Button type="primary" size="large" href={_proUrl} target="_blank">{__('Get LayoutGlut Pro', 'layoutglut')}</Button>
        </div>

        <div className="lg-pro-grid lg-pro-grid-3">
          {PRO_FEATURES.map((f) => (
            <div className="lg-pro-item lg-settings-card" key={f.tag}>
              <span className="ic"><FontAwesomeIcon icon={f.icon} /></span>
              <div><strong>{f.title}</strong><p>{f.desc}</p></div>
            </div>
          ))}
        </div>

        <PageTitle title={__('Free vs Pro', 'layoutglut')} />
        <div className="lg-card">
          <table className="lg-compare">
            <thead><tr><th>{__('Feature', 'layoutglut')}</th><th>{__('Free', 'layoutglut')}</th><th className="lg-compare-pro">{__('Pro', 'layoutglut')}</th></tr></thead>
            <tbody>
              {COMPARE.map((row) => (
                <tr key={row[0]}><td>{row[0]}</td><td>{row[1]}</td><td className="lg-compare-pro">{row[2]}</td></tr>
              ))}
            </tbody>
          </table>
        </div>
      </main>
    </div>
  );
}
