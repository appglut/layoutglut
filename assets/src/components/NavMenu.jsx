import React, { useState } from 'react';
import { Drawer } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faFileLines, faGear, faStar, faToolbox, faHouse, faStore, faPlus } from '@fortawesome/free-solid-svg-icons';
import { __ } from '@wordpress/i18n';
import { _pg, _dashboard, _logo, _admin } from './adminData';
import { applyFilters, isPro } from '../extend';

/** Items of the side menu and the header tabs. Add-ons: filter layoutglut.navMenu.items. */
export function navItems() {
  return applyFilters('layoutglut.navMenu.items', [
    { key: 'files', label: __('Preview Files', 'layoutglut'), icon: faFileLines, href: _pg.files },
    { key: 'settings', label: __('Global Settings', 'layoutglut'), icon: faGear, href: _pg.settings },
    { key: 'tools', label: __('Tools', 'layoutglut'), icon: faToolbox, href: _pg.tools },
    ...(isPro() ? [] : [{ key: 'pro', label: __('Pro Features', 'layoutglut'), icon: faStar, href: _pg.pro, pro: true }]),
  ]).filter((i) => i.href);
}

/** Three-bar button that opens the side menu (same as FormGlut). */
export default function NavMenu() {
  const [open, setOpen] = useState(false);
  const current = _admin.page;
  return (
    <>
      <button type="button" className="lg-hamburger" aria-label={__('Open menu', 'layoutglut')} aria-expanded={open} onClick={() => setOpen(true)}>
        <span /><span /><span />
      </button>
      <Drawer
        open={open}
        onClose={() => setOpen(false)}
        placement="left"
        width={280}
        title={<img src={_logo()} alt="LayoutGlut" className="lg-drawer-logo" />}
        rootClassName="lg-nav-drawer"
        styles={{ body: { padding: '12px 0' }, header: { background: 'linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%)', borderBottom: 0 } }}
      >
        <nav className="lg-nav-list">
          {navItems().map((i) => (
            <a key={i.key} href={i.href} className={i.key === current ? 'active' : ''}>
              <span className="ic"><FontAwesomeIcon icon={i.icon} /></span>
              {i.label}
            </a>
          ))}
        </nav>
        <div className="lg-nav-foot">
          <a href={_admin.new_product}><span className="ic"><FontAwesomeIcon icon={faPlus} /></span>{__('New product', 'layoutglut')}</a>
          <a href={_admin.shop_url} target="_blank" rel="noreferrer"><span className="ic"><FontAwesomeIcon icon={faStore} /></span>{__('View shop', 'layoutglut')}</a>
          <a href={_dashboard}><span className="ic"><FontAwesomeIcon icon={faHouse} /></span>{__('WordPress Dashboard', 'layoutglut')}</a>
        </div>
      </Drawer>
    </>
  );
}
