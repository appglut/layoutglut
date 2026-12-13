import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Button, Empty, Input, Modal, Select, Skeleton, Switch, Table, Tag, Tooltip, message, Spin } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faPlus, faPen, faArrowUpRightFromSquare, faMagnifyingGlass, faLock, faTriangleExclamation, faEyeSlash } from '@fortawesome/free-solid-svg-icons';
import { __, sprintf } from '@wordpress/i18n';
import Header, { PageTitle } from '../components/Header';
import { listProducts, searchProducts, toggleFile } from '../services/api';
import { _admin, _groups, _pg } from '../components/adminData';
import { applyFilters, isPro } from '../extend';

const GROUP_SHORT = { pdf: 'PDF', word: 'Word', excel: 'Excel', powerpoint: 'PowerPoint', image: __('Images', 'layoutglut'), video: __('Video', 'layoutglut'), audio: __('Audio', 'layoutglut'), text: __('Text', 'layoutglut') };

function displayTag(value) {
  if (value === 'show') return <Tag color="green">{__('Always', 'layoutglut')}</Tag>;
  if (value === 'hide') return <Tag>{__('Hidden', 'layoutglut')}</Tag>;
  return <Tag color="blue">{__('Global', 'layoutglut')}</Tag>;
}

function fileReason(f) {
  if (!f.group) return __('This file type cannot be previewed.', 'layoutglut');
  if (!f.enabled) return __('Turned off for this product.', 'layoutglut');
  if (f.protected && !isPro()) return __('In the protected WooCommerce folder — needs a public sample file or LayoutGlut Pro.', 'layoutglut');
  return '';
}

function AddPreviewModal({ open, onClose }) {
  const [term, setTerm] = useState('');
  const [loading, setLoading] = useState(false);
  const [items, setItems] = useState([]);
  const timer = useRef();

  useEffect(() => {
    if (!open) return undefined;
    clearTimeout(timer.current);
    timer.current = setTimeout(() => {
      setLoading(true);
      searchProducts(term).then((d) => setItems(d.products)).catch((e) => message.error(e.message)).finally(() => setLoading(false));
    }, 250);
    return () => clearTimeout(timer.current);
  }, [term, open]);

  return (
    <Modal open={open} onCancel={onClose} footer={null} title={__('Add a preview to a product', 'layoutglut')} width={620} destroyOnClose>
      <p className="lg-muted">{__('Choose a product. Its edit screen opens at the "File Preview" box, where you pick the files.', 'layoutglut')}</p>
      <Input autoFocus size="large" allowClear prefix={<FontAwesomeIcon icon={faMagnifyingGlass} />} placeholder={__('Search products…', 'layoutglut')} value={term} onChange={(e) => setTerm(e.target.value)} />
      <div className="lg-pick-list">
        {loading && <div className="lg-center"><Spin /></div>}
        {!loading && !items.length && <Empty description={__('No products found', 'layoutglut')} />}
        {!loading && items.map((p) => (
          <a key={p.id} className="lg-pick" href={p.edit}>
            <span className="lg-pick-name">{p.name}</span>
            <span className="lg-pick-meta">
              {p.downloadable && <Tag color="purple">{sprintf(__('%d downloads', 'layoutglut'), p.downloads)}</Tag>}
              {p.has_preview && <Tag color="green">{__('Has preview', 'layoutglut')}</Tag>}
            </span>
          </a>
        ))}
      </div>
      <div className="lg-modal-foot"><a href={_admin.new_product}>{__('Or create a new product', 'layoutglut')}</a></div>
    </Modal>
  );
}

export default function FilesPage() {
  const [data, setData] = useState(null);
  const [search, setSearch] = useState('');
  const [group, setGroup] = useState('');
  const [adding, setAdding] = useState(false);

  const load = () => listProducts().then(setData).catch((e) => { message.error(e.message); setData({ rows: [], counts: {}, totals: {} }); });
  useEffect(() => { load(); }, []);

  const rows = useMemo(() => {
    if (!data) return [];
    const q = search.trim().toLowerCase();
    return data.rows.filter((r) => (!q || r.name.toLowerCase().includes(q) || (r.sku || '').toLowerCase().includes(q) || r.files.some((f) => f.label.toLowerCase().includes(q)))
      && (!group || r.files.some((f) => f.group === group)));
  }, [data, search, group]);

  const onToggle = (row, file, enabled) => {
    setData((d) => ({ ...d, rows: d.rows.map((r) => (r.id !== row.id ? r : { ...r, files: r.files.map((f) => (f.key === file.key ? { ...f, enabled, visible: enabled && !!f.group && (isPro() || !f.protected) } : f)) })) }));
    toggleFile(row.id, file.key, enabled).catch((e) => { message.error(e.message); load(); });
  };

  let columns = [
    {
      title: __('Product', 'layoutglut'),
      key: 'product',
      render: (_, r) => (
        <div className="lg-prod">
          <img src={r.image} alt="" />
          <div>
            <a className="lg-prod-name" href={r.edit}>{r.name}</a>
            <div className="lg-prod-sub">
              {r.status !== 'publish' && <Tag>{r.status}</Tag>}
              {r.sku && <span>SKU {r.sku}</span>}
            </div>
          </div>
        </div>
      ),
    },
    {
      title: __('Files', 'layoutglut'),
      key: 'files',
      render: (_, r) => (
        <div className="lg-chips">
          {r.files.map((f) => {
            const reason = fileReason(f);
            return (
              <Tooltip key={f.key} title={<span>{f.label}{f.size ? ' · ' + f.size : ''}{reason ? <><br />{reason}</> : null}</span>}>
                <span className={'lg-file-chip lg-g-' + (f.group || 'none') + (f.visible ? '' : ' is-off')}>
                  {f.protected && <FontAwesomeIcon icon={faLock} />}
                  {(f.ext || '?').toUpperCase()}
                </span>
              </Tooltip>
            );
          })}
        </div>
      ),
    },
    {
      title: __('Product page', 'layoutglut'),
      key: 'product_display',
      width: 120,
      render: (_, r) => displayTag(r.display.product),
    },
    {
      title: __('Shop cards', 'layoutglut'),
      key: 'shop_display',
      width: 110,
      render: (_, r) => displayTag(r.display.shop),
    },
    // Views exist only with Pro (analytics); the free plugin shows no locked column.
    ...(isPro() ? [{
      title: __('Views', 'layoutglut'),
      key: 'views',
      width: 90,
      render: (_, r) => <strong>{r.views ?? 0}</strong>,
    }] : []),
    {
      title: '',
      key: 'actions',
      width: 110,
      align: 'right',
      render: (_, r) => (
        <div className="lg-row-actions">
          <Tooltip title={__('Edit preview files', 'layoutglut')}><a href={r.edit}><FontAwesomeIcon icon={faPen} /></a></Tooltip>
          <Tooltip title={__('View product', 'layoutglut')}><a href={r.view} target="_blank" rel="noreferrer"><FontAwesomeIcon icon={faArrowUpRightFromSquare} /></a></Tooltip>
        </div>
      ),
    },
  ];
  columns = applyFilters('layoutglut.files.columns', columns);

  const expanded = (r) => (
    <table className="lg-sub">
      <tbody>
        {r.files.map((f) => {
          const reason = fileReason(f);
          return (
            <tr key={f.key}>
              <td style={{ width: 70 }}><span className={'lg-file-chip lg-g-' + (f.group || 'none')}>{(f.ext || '?').toUpperCase()}</span></td>
              <td><strong>{f.label}</strong> <span className="lg-muted">{f.size}</span>
                {reason && f.enabled && <div className="lg-warn-line"><FontAwesomeIcon icon={faTriangleExclamation} /> {reason}</div>}
              </td>
              <td style={{ width: 160 }} className="lg-muted">{{ download: __('Downloadable file', 'layoutglut'), media: __('Media library', 'layoutglut'), url: __('Link', 'layoutglut') }[f.source]}</td>
              <td style={{ width: 90, textAlign: 'right' }}><Switch size="small" checked={f.enabled} onChange={(v) => onToggle(r, f, v)} /></td>
            </tr>
          );
        })}
      </tbody>
    </table>
  );

  const totals = (data && data.totals) || {};
  const counts = (data && data.counts) || {};

  return (
    <div className="lg-app">
      <Header />
      <main className="lg-main">
        <PageTitle
          title={__('Preview Files', 'layoutglut')}
          subtitle={__('Products whose files customers can preview before buying.', 'layoutglut')}
          extra={<Button type="primary" size="large" icon={<FontAwesomeIcon icon={faPlus} />} onClick={() => setAdding(true)}>{__('Add preview', 'layoutglut')}</Button>}
        />

        <div className="lg-stats">
          <div className="lg-stat"><span>{__('Products with previews', 'layoutglut')}</span><strong>{data ? totals.products : '–'}</strong></div>
          <div className="lg-stat"><span>{__('Preview files', 'layoutglut')}</span><strong>{data ? totals.files : '–'}</strong></div>
          <div className="lg-stat"><span>{__('Not shown', 'layoutglut')}</span><strong className={totals.hidden ? 'lg-c-warn' : ''}>{data ? totals.hidden : '–'}</strong>{totals.hidden ? <em><FontAwesomeIcon icon={faEyeSlash} /> {__('see the grey chips', 'layoutglut')}</em> : null}</div>
          <div className="lg-stat lg-stat-types">
            <span>{__('By type', 'layoutglut')}</span>
            <div className="lg-chips">
              {Object.keys(counts).filter((g) => counts[g]).map((g) => <span key={g} className={'lg-file-chip lg-g-' + g}>{GROUP_SHORT[g] || g} {counts[g]}</span>)}
              {data && !Object.values(counts).some(Boolean) && <span className="lg-muted">—</span>}
            </div>
          </div>
        </div>

        <div className="lg-card">
          <div className="lg-toolbar">
            <Input allowClear prefix={<FontAwesomeIcon icon={faMagnifyingGlass} />} placeholder={__('Search products or files', 'layoutglut')} value={search} onChange={(e) => setSearch(e.target.value)} style={{ maxWidth: 320 }} />
            <Select value={group} onChange={setGroup} style={{ width: 200 }} options={[{ value: '', label: __('All file types', 'layoutglut') }, ...Object.keys(_groups).map((g) => ({ value: g, label: GROUP_SHORT[g] || g }))]} />
            <span className="lg-grow" />
            <a href={_pg.settings}>{__('Where previews show →', 'layoutglut')}</a>
          </div>
          {!data ? <div style={{ padding: 24 }}><Skeleton active /></div> : (
            <Table
              rowKey="id"
              columns={columns}
              dataSource={rows}
              expandable={{ expandedRowRender: expanded }}
              pagination={{ pageSize: 20, hideOnSinglePage: true }}
              locale={{
                emptyText: (
                  <Empty description={data.rows.length ? __('No products match.', 'layoutglut') : __('No product has preview files yet.', 'layoutglut')}>
                    {!data.rows.length && <Button type="primary" onClick={() => setAdding(true)}>{__('Add your first preview', 'layoutglut')}</Button>}
                  </Empty>
                ),
              }}
            />
          )}
        </div>
      </main>
      <AddPreviewModal open={adding} onClose={() => setAdding(false)} />
    </div>
  );
}
