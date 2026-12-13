/**
 * Product Page Builder: customise the chosen full page design — what shows, layout, colours, fonts and
 * spacing — with a live preview. Controls come from LayoutGlut_Builder::spec(); the preview applies the
 * same rules (builderCss) as the storefront.
 */
import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Button, ColorPicker, Empty, Input, InputNumber, Segmented, Select, Skeleton, Switch, message } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faPlus, faTrash, faRotateLeft } from '@fortawesome/free-solid-svg-icons';
import { __ } from '@wordpress/i18n';
import { request } from '../services/api';
import { builderCss } from '../components/TemplatePicker';

const GROUPS = [
  { key: 'content', label: __('Content', 'layoutglut') },
  { key: 'layout', label: __('Layout', 'layoutglut') },
  { key: 'style', label: __('Style', 'layoutglut') },
];

const visible = (f, values) => !f.show_if || Object.keys(f.show_if).every((k) => values[k] === f.show_if[k]);

function Control({ field, value, onChange, icons }) {
  switch (field.type) {
    case 'switch':
      return <Switch checked={!!value} onChange={onChange} />;
    case 'number':
      return <InputNumber value={value} min={field.min} max={field.max} onChange={(v) => onChange(v ?? field.default)} style={{ width: 120 }} />;
    case 'color':
      return <ColorPicker value={value || undefined} allowClear showText format="hex" onChange={(c) => onChange(c ? c.toHexString() : '')} onClear={() => onChange('')} />;
    case 'select':
      return <Select value={value} options={field.options} onChange={onChange} style={{ minWidth: 200 }} />;
    case 'features':
      return (
        <div className="lg-pb-features">
          {(value || []).map((f, i) => (
            <div className="lg-pb-feature" key={i}>
              <Select
                value={f.icon}
                style={{ width: 70 }}
                options={Object.keys(icons).map((k) => ({ value: k, label: icons[k] }))}
                onChange={(v) => onChange(value.map((x, j) => (j === i ? { ...x, icon: v } : x)))}
              />
              <Input value={f.title} placeholder={__('Title', 'layoutglut')} onChange={(e) => onChange(value.map((x, j) => (j === i ? { ...x, title: e.target.value } : x)))} />
              <Input value={f.text} placeholder={__('Text', 'layoutglut')} onChange={(e) => onChange(value.map((x, j) => (j === i ? { ...x, text: e.target.value } : x)))} />
              <Button type="text" danger icon={<FontAwesomeIcon icon={faTrash} />} aria-label={__('Remove', 'layoutglut')} onClick={() => onChange(value.filter((_, j) => j !== i))} />
            </div>
          ))}
          {(value || []).length < 6 && (
            <Button size="small" icon={<FontAwesomeIcon icon={faPlus} />} onClick={() => onChange([...(value || []), { icon: 'star', title: '', text: '' }])}>{__('Add feature', 'layoutglut')}</Button>
          )}
        </div>
      );
    default:
      return <Input value={value} onChange={(e) => onChange(e.target.value)} style={{ maxWidth: 260 }} />;
  }
}

const WIDTHS = { desktop: 1180, tablet: 768, mobile: 390 };

/** The preview at its real device width, scaled down to fit the available space. */
function PreviewFrame({ doc, device }) {
  const box = useRef(null);
  const [avail, setAvail] = useState(700);
  useEffect(() => {
    if (!box.current) return undefined;
    const update = () => setAvail(Math.max(300, box.current.clientWidth - 32));
    update();
    const ro = new ResizeObserver(update);
    ro.observe(box.current);
    return () => ro.disconnect();
  }, []);
  const w = WIDTHS[device];
  const k = Math.min(1, avail / w);
  const h = 900;
  return (
    <div className="lg-pb-stage" ref={box}>
      <div style={{ width: w * k, height: h * k, flex: 'none' }}>
        <iframe
          title={__('Page preview', 'layoutglut')}
          srcDoc={doc}
          style={{ width: w, height: h, border: 0, background: '#fff', borderRadius: 10, boxShadow: '0 4px 24px rgba(15,23,42,.08)', transform: `scale(${k})`, transformOrigin: '0 0', display: 'block' }}
        />
      </div>
    </div>
  );
}

export default function PageBuilder() {
  const [data, setData] = useState(null);
  const [valuesBy, setValuesBy] = useState({});
  const [savedBy, setSavedBy] = useState({});
  const [html, setHtml] = useState({});
  const [template, setTemplate] = useState('');
  const [savedTemplate, setSavedTemplate] = useState('');
  const [group, setGroup] = useState('content');
  const [device, setDevice] = useState('desktop');
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    request('get_builder').then((d) => {
      setData(d);
      setValuesBy(d.values);
      setSavedBy(d.values);
      setTemplate(d.template);
      setSavedTemplate(d.template);
    }).catch((e) => message.error(e.message));
  }, []);

  const tpl = useMemo(() => (data ? data.templates.find((t) => t.id === template) || data.templates[0] : null), [data, template]);
  const values = (tpl && valuesBy[tpl.id]) || {};
  const saved = (tpl && savedBy[tpl.id]) || {};
  const tplId = tpl ? tpl.id : '';

  // The design page itself is the preview: fetch it once, then add the builder's CSS on top.
  useEffect(() => {
    if (!tpl || !tpl.design || html[tpl.id]) return;
    fetch(tpl.design).then((r) => r.text()).then((t) => setHtml((h) => ({ ...h, [tpl.id]: t.replace('<head>', `<head><base href="${tpl.design.split('?')[0].replace(/[^/]*$/, '')}">`) }))).catch(() => {});
  }, [tpl, html]);

  const doc = useMemo(() => {
    const src = tpl && html[tpl.id];
    if (!src || !data) return '';
    return src.replace('</head>', `<style id="lg-builder">${builderCss(data.spec, values, true)}</style></head>`);
  }, [html, tpl, data, values]);
  const dirty = JSON.stringify(values) !== JSON.stringify(saved) || template !== savedTemplate;
  const set = (key, v) => setValuesBy((s) => ({ ...s, [tplId]: { ...s[tplId], [key]: v } }));

  const save = () => {
    setSaving(true);
    request('save_builder', { values, template: tplId })
      .then((d) => { setValuesBy((s) => ({ ...s, [tplId]: d.values })); setSavedBy((s) => ({ ...s, [tplId]: d.values })); setSavedTemplate(d.template); setData((x) => ({ ...x, position: d.position })); message.success(__('Page builder saved', 'layoutglut')); })
      .catch((e) => message.error(e.message))
      .finally(() => setSaving(false));
  };
  const reset = () => {
    request('reset_builder', { template: tplId }).then((d) => { setValuesBy((s) => ({ ...s, [tplId]: d.values })); setSavedBy((s) => ({ ...s, [tplId]: d.values })); message.success(__('Reset to the design defaults', 'layoutglut')); }).catch((e) => message.error(e.message));
  };

  if (!data) return <div className="lg-settings-card"><Skeleton active paragraph={{ rows: 10 }} /></div>;
  if (!data.templates.length) return <Empty description={__('No page designs available.', 'layoutglut')} />;

  const fields = data.spec.filter((f) => f.group === group && visible(f, values) && (f.templates === null || f.templates === undefined || f.templates.includes(tplId)));
  const notActive = data.position !== 'page';

  return (
    <div className="lg-pb">
      <aside className="lg-pb-side">
        <div className="lg-pb-head">
          <h2>{__('Page Builder', 'layoutglut')}</h2>
          <p className="lg-muted">{__('Customise the page design you chose: what shows, how it is laid out and how it looks. The preview updates as you change things.', 'layoutglut')}</p>
          {notActive && <p className="lg-pb-note">{__('Your theme is a block theme, which keeps its own product page. Page designs apply to classic themes; here the file gallery replaces the product image.', 'layoutglut')}</p>}
        </div>

        <div className="lg-pb-block">
          <label className="lg-pb-label">{__('Design', 'layoutglut')}</label>
          <Select
            value={template}
            style={{ width: '100%' }}
            onChange={setTemplate}
            options={data.templates.map((t) => ({ value: t.id, label: t.name + (t.badge ? ' · ' + t.badge : '') }))}
          />
          {tpl && <p className="lg-muted lg-pb-desc">{tpl.desc}</p>}
        </div>

        <Segmented block value={group} onChange={setGroup} options={GROUPS.map((g) => ({ label: g.label, value: g.key }))} className="lg-pb-tabs" />

        <div className="lg-pb-fields">
          {fields.map((f) => (
            <div className={'lg-pb-field lg-pb-field-' + f.type} key={f.key}>
              <div className="lg-pb-field-label">
                <label>{f.label}</label>
                {f.help && <p>{f.help}</p>}
              </div>
              <Control field={f} value={values[f.key]} onChange={(v) => set(f.key, v)} icons={data.icons} />
            </div>
          ))}
        </div>

        <div className="lg-pb-actions">
          <Button icon={<FontAwesomeIcon icon={faRotateLeft} />} onClick={reset}>{__('Reset', 'layoutglut')}</Button>
          <Button onClick={() => { setValuesBy((s) => ({ ...s, [tplId]: saved })); setTemplate(savedTemplate); }} disabled={!dirty}>{__('Discard', 'layoutglut')}</Button>
          <Button type="primary" loading={saving} disabled={!dirty} onClick={save}>{__('Save', 'layoutglut')}</Button>
        </div>
      </aside>

      <section className="lg-pb-preview">
        <div className="lg-pb-bar">
          <strong>{__('Live preview', 'layoutglut')}</strong>
          <Segmented value={device} onChange={setDevice} options={[{ label: __('Desktop', 'layoutglut'), value: 'desktop' }, { label: __('Tablet', 'layoutglut'), value: 'tablet' }, { label: __('Mobile', 'layoutglut'), value: 'mobile' }]} />
        </div>
        <PreviewFrame doc={doc} device={device} />
      </section>
    </div>
  );
}
