/**
 * Extension API of the LayoutGlut admin app (window.layoutglut), the same shape as FormGlut's.
 *
 * Add-ons register with wp.hooks before the page is drawn:
 *   layoutglut.hooks.addFilter('layoutglut.adminPages', 'my-addon', (pages) => ({ ...pages, reports: ReportsPage }));
 * Filters: layoutglut.adminPages, layoutglut.navMenu.items, layoutglut.settings.fieldTypes,
 * layoutglut.files.columns, layoutglut.tools.cards. Action: layoutglut.ready.
 * Components must use window.layoutglut.React (they are drawn in LayoutGlut's React tree).
 */
import React from 'react';
import * as ReactDOMClient from 'react-dom/client';
import {
  Button, Card, Checkbox, Col, Collapse, Drawer, Dropdown, Empty, Input, InputNumber, message, Modal, Popconfirm,
  Radio, Result, Row, Select, Skeleton, Space, Spin, Switch, Table, Tabs, Tag, Tooltip, Upload, ColorPicker,
} from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { __, _x, _n, sprintf } from '@wordpress/i18n';

export const API_VERSION = 1;

const antd = {
  Button, Card, Checkbox, Col, Collapse, Drawer, Dropdown, Empty, Input, InputNumber, message, Modal, Popconfirm,
  Radio, Result, Row, Select, Skeleton, Space, Spin, Switch, Table, Tabs, Tag, Tooltip, Upload, ColorPicker,
};

function createHooks() {
  const store = { filters: {}, actions: {} };
  const add = (type) => (name, ns, cb, priority = 10) => {
    (store[type][name] = store[type][name] || []).push({ ns, cb, priority });
    store[type][name].sort((a, b) => a.priority - b.priority);
  };
  return {
    addFilter: add('filters'),
    addAction: add('actions'),
    applyFilters: (name, value, ...args) => (store.filters[name] || []).reduce((v, h) => h.cb(v, ...args), value),
    doAction: (name, ...args) => (store.actions[name] || []).forEach((h) => h.cb(...args)),
  };
}

const hooks = (window.wp && window.wp.hooks) || createHooks();

/** Apply a filter; a failing add-on callback is skipped instead of blanking the page. */
export function applyFilters(name, value, ...args) {
  try {
    return hooks.applyFilters(name, value, ...args);
  } catch (e) {
    console.error('[LayoutGlut] filter "' + name + '" failed:', e); // eslint-disable-line no-console
    return value;
  }
}

export function doAction(name, ...args) {
  try {
    hooks.doAction(name, ...args);
  } catch (e) {
    console.error('[LayoutGlut] action "' + name + '" failed:', e); // eslint-disable-line no-console
  }
}

export const isPro = () => !!(window.layoutglut_admin && window.layoutglut_admin.pro_enabled);

const api = {
  apiVersion: API_VERSION,
  version: (window.layoutglut_admin && window.layoutglut_admin.version) || '',
  hooks,
  applyFilters,
  doAction,
  isPro,
  React,
  ReactDOM: ReactDOMClient,
  antd,
  FontAwesomeIcon,
  i18n: { __, _x, _n, sprintf },
  components: {},
  utils: {},
};
window.layoutglut = api;

export function expose(components = {}, utils = {}) {
  Object.assign(api.components, components);
  Object.assign(api.utils, utils);
}

/** Draw the page after add-on scripts ran (module scripts run before DOMContentLoaded). */
export function boot(render) {
  const start = () => {
    const queue = window.layoutglutReady || [];
    queue.forEach((cb) => { try { cb(api); } catch (e) { console.error(e); } }); // eslint-disable-line no-console
    window.layoutglutReady = { push: (cb) => { try { cb(api); } catch (e) { console.error(e); } } }; // eslint-disable-line no-console
    doAction('layoutglut.ready', api);
    render();
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
}

export default api;
