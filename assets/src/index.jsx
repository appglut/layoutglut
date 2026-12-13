import { boot, expose, applyFilters } from './extend';
import React from 'react';
import { createRoot } from 'react-dom/client';
import { ConfigProvider, App as AntApp } from 'antd';
import 'antd/dist/reset.css';
import './admin.css';
import Header, { PageTitle } from './components/Header';
import FilesPage from './pages/FilesPage';
import SettingsPage, { FieldInput } from './pages/SettingsPage';
import ToolsPage from './pages/ToolsPage';
import ProFeaturesPage from './pages/ProFeaturesPage';
import * as api from './services/api';

expose({ Header, PageTitle, FieldInput }, { api });

const theme = {
  token: { colorPrimary: '#e0185f', borderRadius: 8, fontFamily: "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif" },
};

boot(() => {
  const pages = applyFilters('layoutglut.adminPages', { files: FilesPage, settings: SettingsPage, tools: ToolsPage, pro: ProFeaturesPage });
  const key = (window.layoutglut_admin && window.layoutglut_admin.page) || 'files';
  const Page = pages[key] || FilesPage;
  const root = document.getElementById('layoutglut-root');
  if (!root) return;
  createRoot(root).render(
    <ConfigProvider theme={theme}>
      <AntApp><Page /></AntApp>
    </ConfigProvider>
  );
});
