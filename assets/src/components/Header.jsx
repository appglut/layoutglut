import React from 'react';
import { __ } from '@wordpress/i18n';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faHouse, faChevronLeft } from '@fortawesome/free-solid-svg-icons';
import { _dashboard, _logo, _admin } from './adminData';
import NavMenu, { navItems } from './NavMenu';
import { isPro } from '../extend';

/** Dark top bar with the menu button, logo and page tabs (FormGlut style). */
export default function Header({ right }) {
  return (
    <header className="lg-header">
      <div className="lg-header-left">
        <NavMenu />
        <a href={_dashboard} className="lg-header-back" title={__('Back to WordPress Admin', 'layoutglut')}>
          <FontAwesomeIcon icon={faChevronLeft} />
          <FontAwesomeIcon icon={faHouse} />
        </a>
        <img src={_logo()} alt="LayoutGlut" className="lg-logo-img" />
        {isPro() && <span className="lg-pro-pill">PRO</span>}
      </div>
      <nav className="lg-header-nav">
        {navItems().map((n) => (
          <a key={n.key} href={n.href} className={(n.key === _admin.page ? 'active' : '') + (n.pro ? ' lg-nav-pro' : '')}>
            {n.pro ? '⭐ ' : ''}{n.label}
          </a>
        ))}
      </nav>
      <div className="lg-header-right">{right}</div>
    </header>
  );
}

/** Page title row below the header. */
export function PageTitle({ title, subtitle, extra }) {
  return (
    <div className="lg-page-title">
      <div>
        <h1>{title}</h1>
        {subtitle && <p>{subtitle}</p>}
      </div>
      {extra && <div className="lg-page-extra">{extra}</div>}
    </div>
  );
}
