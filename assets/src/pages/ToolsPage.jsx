import React, { useEffect, useRef, useState } from 'react';
import { Button, Checkbox, Popconfirm, Skeleton, message } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faDownload, faUpload, faRotateLeft, faTrash, faCircleCheck, faCircleXmark, faCircleMinus, faHeartPulse } from '@fortawesome/free-solid-svg-icons';
import { __, sprintf } from '@wordpress/i18n';
import Header, { PageTitle } from '../components/Header';
import { deleteAll, exportData, importData, resetSettings, systemStatus } from '../services/api';
import { applyFilters } from '../extend';

function StatusIcon({ ok }) {
  if (ok === true) return <FontAwesomeIcon icon={faCircleCheck} className="lg-c-ok" />;
  if (ok === false) return <FontAwesomeIcon icon={faCircleXmark} className="lg-c-bad" />;
  return <FontAwesomeIcon icon={faCircleMinus} className="lg-muted" />;
}

export default function ToolsPage() {
  const [status, setStatus] = useState(null);
  const [what, setWhat] = useState(['settings', 'products']);
  const [busy, setBusy] = useState('');
  const fileInput = useRef();

  useEffect(() => { systemStatus().then((d) => setStatus(d.items)).catch((e) => message.error(e.message)); }, []);

  const doExport = () => {
    setBusy('export');
    exportData().then((d) => {
      const blob = new Blob([JSON.stringify(d, null, 2)], { type: 'application/json' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = 'layoutglut-export-' + new Date().toISOString().slice(0, 10) + '.json';
      a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }).catch((e) => message.error(e.message)).finally(() => setBusy(''));
  };

  const doImport = (file) => {
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
      let data;
      try { data = JSON.parse(reader.result); } catch (e) { message.error(__('This file is not valid JSON.', 'layoutglut')); return; }
      setBusy('import');
      importData(data, what).then((r) => {
        message.success(sprintf(__('Imported: settings %1$s, %2$d products (%3$d skipped).', 'layoutglut'), r.settings ? '✓' : '—', r.products, r.skipped));
      }).catch((e) => message.error(e.message)).finally(() => { setBusy(''); fileInput.current.value = ''; });
    };
    reader.readAsText(file);
  };

  const cards = applyFilters('layoutglut.tools.cards', []);

  return (
    <div className="lg-app">
      <Header />
      <main className="lg-main">
        <PageTitle title={__('Tools', 'layoutglut')} subtitle={__('System status, backup and maintenance.', 'layoutglut')} />
        <div className="lg-tools-grid">
          <section className="lg-settings-card lg-span-2">
            <h2><FontAwesomeIcon icon={faHeartPulse} /> {__('System status', 'layoutglut')}</h2>
            {!status ? <Skeleton active /> : (
              <table className="lg-status">
                <tbody>
                  {status.map((row) => (
                    <tr key={row.label}>
                      <td className="lg-status-ic"><StatusIcon ok={row.ok} /></td>
                      <th>{row.label}</th>
                      <td>{row.value}{row.help && <div className="lg-muted lg-small">{row.help}</div>}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            )}
          </section>

          <section className="lg-settings-card">
            <h2><FontAwesomeIcon icon={faDownload} /> {__('Export', 'layoutglut')}</h2>
            <p className="lg-muted">{__('Download the settings and the preview files of every product as a JSON file.', 'layoutglut')}</p>
            <Button icon={<FontAwesomeIcon icon={faDownload} />} loading={busy === 'export'} onClick={doExport}>{__('Export JSON', 'layoutglut')}</Button>
          </section>

          <section className="lg-settings-card">
            <h2><FontAwesomeIcon icon={faUpload} /> {__('Import', 'layoutglut')}</h2>
            <p className="lg-muted">{__('Products are matched by SKU, then by ID. Media library files must exist on this site.', 'layoutglut')}</p>
            <Checkbox.Group value={what} onChange={setWhat} options={[{ value: 'settings', label: __('Settings', 'layoutglut') }, { value: 'products', label: __('Product preview files', 'layoutglut') }]} />
            <div style={{ marginTop: 12 }}>
              <input ref={fileInput} type="file" accept="application/json,.json" hidden onChange={(e) => doImport(e.target.files[0])} />
              <Button icon={<FontAwesomeIcon icon={faUpload} />} disabled={!what.length} loading={busy === 'import'} onClick={() => fileInput.current.click()}>{__('Choose JSON file', 'layoutglut')}</Button>
            </div>
          </section>

          <section className="lg-settings-card">
            <h2><FontAwesomeIcon icon={faRotateLeft} /> {__('Reset settings', 'layoutglut')}</h2>
            <p className="lg-muted">{__('Restore every Global Setting to its default. Product preview files are kept.', 'layoutglut')}</p>
            <Popconfirm title={__('Reset all settings to defaults?', 'layoutglut')} okText={__('Reset', 'layoutglut')} onConfirm={() => resetSettings().then(() => message.success(__('Settings reset', 'layoutglut'))).catch((e) => message.error(e.message))}>
              <Button>{__('Reset settings', 'layoutglut')}</Button>
            </Popconfirm>
          </section>

          <section className="lg-settings-card lg-danger">
            <h2><FontAwesomeIcon icon={faTrash} /> {__('Delete all preview files', 'layoutglut')}</h2>
            <p className="lg-muted">{__('Remove the preview list from every product. The files themselves are not deleted. Export first if you may need it.', 'layoutglut')}</p>
            <Popconfirm title={__('Remove preview files from all products?', 'layoutglut')} description={__('This cannot be undone.', 'layoutglut')} okText={__('Delete', 'layoutglut')} okButtonProps={{ danger: true }} onConfirm={() => deleteAll().then((r) => message.success(sprintf(__('Removed from %d products', 'layoutglut'), r.products))).catch((e) => message.error(e.message))}>
              <Button danger>{__('Delete all', 'layoutglut')}</Button>
            </Popconfirm>
          </section>

          {cards.map((C, i) => <C key={i} />)}
        </div>
      </main>
    </div>
  );
}
