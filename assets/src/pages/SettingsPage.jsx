import React, { useEffect, useMemo, useState } from 'react';
import { Button, Checkbox, ColorPicker, Input, InputNumber, Radio, Select, Skeleton, Switch, message } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import {
  faBox, faStore, faEye, faPalette, faSliders, faLock, faStar, faShieldHalved, faUserCheck, faFileLines, faCircleCheck,
} from '@fortawesome/free-solid-svg-icons';
import { __ } from '@wordpress/i18n';
import Header, { PageTitle } from '../components/Header';
import { getSettings, saveSettings } from '../services/api';
import TemplatePicker from '../components/TemplatePicker';
import PageBuilder from './PageBuilder';
import { applyFilters } from '../extend';

const ICONS = { box: faBox, store: faStore, eye: faEye, palette: faPalette, sliders: faSliders, lock: faLock, shield: faShieldHalved, user: faUserCheck, file: faFileLines, star: faStar };

/** Whether a field's show_if conditions match. */
function visible(field, values) {
  if (!field.show_if) return true;
  return Object.keys(field.show_if).every((k) => {
    const want = field.show_if[k];
    return Array.isArray(want) ? want.includes(values[k]) : values[k] === want;
  });
}

/** Input for one field. Add-ons add field types with the layoutglut.settings.fieldTypes filter. */
export function FieldInput({ field, value, onChange }) {
  const custom = applyFilters('layoutglut.settings.fieldTypes', {});
  if (custom[field.type]) {
    const C = custom[field.type];
    return <C field={field} value={value} onChange={onChange} />;
  }
  switch (field.type) {
    case 'template':
      return <TemplatePicker field={field} value={value} onChange={onChange} />;
    case 'switch':
      return <Switch checked={!!value} onChange={onChange} />;
    case 'number':
      return <InputNumber value={value} min={field.min} max={field.max} step={field.step || 1} onChange={(v) => onChange(v ?? field.default)} style={{ width: 160 }} />;
    case 'color':
      return <ColorPicker value={value || undefined} allowClear showText format="hex" onChange={(c) => onChange(c ? c.toHexString() : '')} onClear={() => onChange('')} />;
    case 'select':
      return <Select value={value} options={field.options} onChange={onChange} style={{ minWidth: 300 }} />;
    case 'multiselect':
      return <Select mode="multiple" value={value || []} options={field.options} onChange={onChange} style={{ minWidth: 300 }} />;
    case 'tags':
      return <Select mode="tags" value={value || []} onChange={onChange} style={{ minWidth: 300 }} tokenSeparators={[',']} />;
    case 'radio':
      return <Radio.Group value={value} onChange={(e) => onChange(e.target.value)} options={field.options} optionType="button" buttonStyle="solid" />;
    case 'checkboxes':
      return <Checkbox.Group className="lg-checks" value={value || []} options={field.options} onChange={onChange} />;
    case 'textarea':
      return <Input.TextArea value={value} rows={3} onChange={(e) => onChange(e.target.value)} placeholder={field.placeholder} />;
    case 'css':
      return <Input.TextArea className="lg-code" value={value} rows={8} onChange={(e) => onChange(e.target.value)} placeholder=".layoutglut .lg-file { … }" spellCheck={false} />;
    default:
      return <Input value={value} onChange={(e) => onChange(e.target.value)} placeholder={field.placeholder} style={{ maxWidth: 420 }} />;
  }
}

export default function SettingsPage() {
  const [schema, setSchema] = useState(null);
  const [values, setValues] = useState({});
  const [saved, setSaved] = useState({});
  const [saving, setSaving] = useState(false);
  const [tab, setTab] = useState(() => (window.location.hash || '').replace('#', '') || 'product');

  useEffect(() => {
    getSettings().then((d) => { setSchema(d.schema); setValues(d.settings); setSaved(d.settings); }).catch((e) => message.error(e.message));
  }, []);

  const tabs = useMemo(() => {
    if (!schema) return [];
    // Only real settings are listed: what Pro adds is described on the separate Pro page (WordPress.org guideline 5).
    const real = schema.map((t) => ({ ...t, locked: false }));
    // Page Builder sits right under Product Page.
    const at = real.findIndex((t) => t.key === 'product');
    real.splice(at + 1, 0, { key: 'builder', label: __('Page Builder', 'layoutglut'), icon: 'sliders', builder: true, sections: [] });
    return real;
  }, [schema]);

  const dirty = JSON.stringify(values) !== JSON.stringify(saved);
  const current = tabs.find((t) => t.key === tab) || tabs[0];

  useEffect(() => {
    const warn = (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } };
    window.addEventListener('beforeunload', warn);
    return () => window.removeEventListener('beforeunload', warn);
  }, [dirty]);

  const pick = (key) => { setTab(key); window.history.replaceState(null, '', '#' + key); };
  const set = (key, v) => setValues((s) => ({ ...s, [key]: v }));

  const save = () => {
    setSaving(true);
    saveSettings(values)
      .then((d) => { setValues(d.settings); setSaved(d.settings); message.success(__('Settings saved', 'layoutglut')); })
      .catch((e) => message.error(e.message))
      .finally(() => setSaving(false));
  };

  return (
    <div className="lg-app">
      <Header right={<Button type="primary" loading={saving} disabled={!dirty} onClick={save}>{__('Save settings', 'layoutglut')}</Button>} />
      <main className="lg-main">
        <PageTitle title={__('Global Settings', 'layoutglut')} subtitle={__('Choose how file previews look on product, shop and archive pages. Each product can show or hide its previews.', 'layoutglut')} />
        {!schema ? <div className="lg-card" style={{ padding: 24 }}><Skeleton active paragraph={{ rows: 8 }} /></div> : (
          <div className="lg-settings">
            <aside className="lg-settings-nav">
              {tabs.map((t) => (
                <button type="button" key={t.key} className={(current && current.key === t.key ? 'active' : '') + (t.locked ? ' locked' : '')} onClick={() => pick(t.key)}>
                  <span className="ic"><FontAwesomeIcon icon={ICONS[t.icon] || faSliders} /></span>
                  <span className="lbl">{t.label}</span>
                  {t.pro && !t.locked && <span className="lg-pro-mini on">PRO</span>}
                </button>
              ))}
            </aside>
            <div className="lg-settings-body">
              {current && current.builder && <PageBuilder />}
              {current && !current.locked && !current.builder && current.sections.map((section, si) => (
                <section className="lg-settings-card" key={si}>
                  {section.title && <h2>{section.title}</h2>}
                  {section.description && <p className="lg-muted lg-section-desc">{section.description}</p>}
                  {section.fields.filter((f) => visible(f, values)).map((f) => (
                    <div className={'lg-field lg-field-' + f.type} key={f.key}>
                      <div className="lg-field-label">
                        <label>{f.label}</label>
                        {f.help && <p>{f.help}</p>}
                      </div>
                      <div className="lg-field-input"><FieldInput field={f} value={values[f.key]} onChange={(v) => set(f.key, v)} /></div>
                    </div>
                  ))}
                </section>
              ))}
              {current && !current.locked && !current.builder && (
                <div className={'lg-savebar' + (dirty ? ' is-dirty' : '')}>
                  <span>{dirty ? __('You have unsaved changes.', 'layoutglut') : <><FontAwesomeIcon icon={faCircleCheck} /> {__('All changes saved.', 'layoutglut')}</>}</span>
                  <Button onClick={() => setValues(saved)} disabled={!dirty}>{__('Discard', 'layoutglut')}</Button>
                  <Button type="primary" loading={saving} disabled={!dirty} onClick={save}>{__('Save settings', 'layoutglut')}</Button>
                </div>
              )}
            </div>
          </div>
        )}
      </main>
    </div>
  );
}
