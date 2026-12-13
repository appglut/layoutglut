import { _admin } from '../components/adminData';

/**
 * Call a LayoutGlut AJAX action (wp_ajax_layoutglut_<action>). Objects are sent as JSON strings.
 * Resolves with `data`, rejects with an Error carrying the server message.
 */
export async function request(action, data = {}) {
  const body = new FormData();
  body.append('action', action.indexOf('layoutglut') === 0 ? action : 'layoutglut_' + action);
  body.append('nonce', _admin.nonce || '');
  Object.keys(data).forEach((key) => {
    const v = data[key];
    body.append(key, v !== null && typeof v === 'object' ? JSON.stringify(v) : String(v));
  });
  const res = await fetch(_admin.ajax_url, { method: 'POST', credentials: 'same-origin', body });
  let json = null;
  try { json = await res.json(); } catch (e) { /* not JSON */ }
  if (!json || !json.success) {
    throw new Error((json && json.data && json.data.message) || 'Request failed (' + res.status + ')');
  }
  return json.data;
}

export const getSettings = () => request('get_settings');
export const saveSettings = (settings) => request('save_settings', { settings });
export const resetSettings = () => request('reset_settings');
export const listProducts = () => request('list_products');
export const searchProducts = (term) => request('search_products', { term });
export const toggleFile = (productId, key, enabled) => request('toggle_file', { product_id: productId, key, enabled: enabled ? 1 : 0 });
export const systemStatus = () => request('system_status');
export const exportData = () => request('export');
export const importData = (data, what) => request('import', { data, what });
export const deleteAll = () => request('delete_all');
