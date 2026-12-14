import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'path';
import { createRequire } from 'module';

const require = createRequire(import.meta.url);

// React comes from WordPress (script handles react and react-dom) instead of being bundled, so the admin
// app always runs on the same React as core. Rollup's `globals` option does not apply to this output, so
// these small virtual modules re-export the window globals WordPress sets up.
const wpGlobals = {
  react: { global: 'React', source: 'react' },
  'react-dom': { global: 'ReactDOM', source: 'react-dom' },
  'react-dom/client': { global: 'ReactDOM', names: ['createRoot', 'hydrateRoot'] },
};
// WordPress only registers react-jsx-runtime from 6.6, and the plugin supports 6.2: build the two JSX
// helpers on createElement instead.
const jsxRuntime = `
const R = window.React;
const make = (type, props, key) => {
  const { children, ...rest } = props || {};
  if (key !== undefined) rest.key = key;
  if (children === undefined) return R.createElement(type, rest);
  return Array.isArray(children) ? R.createElement(type, rest, ...children) : R.createElement(type, rest, children);
};
export const Fragment = R.Fragment;
export const jsx = make;
export const jsxs = make;
export default { Fragment, jsx: make, jsxs: make };
`;
function wordpressReact() {
  const prefix = '\0wp-global:';
  return {
    name: 'wordpress-react-globals',
    enforce: 'pre',
    resolveId(id) {
      return wpGlobals[id] || id === 'react/jsx-runtime' || id === 'react/jsx-dev-runtime' ? prefix + id : null;
    },
    load(id) {
      if (!id.startsWith(prefix)) return null;
      const name = id.slice(prefix.length);
      if (!wpGlobals[name]) return jsxRuntime;
      const { global, source, names } = wpGlobals[name];
      const keys = names || Object.keys(require(source)).filter((k) => k !== 'default' && /^[A-Za-z_$][\w$]*$/.test(k));
      return [`const m = window.${global};`, 'export default m;', ...keys.map((k) => `export const ${k} = m.${k};`)].join('\n');
    },
  };
}

// Admin app only. The storefront viewer (assets/frontend) is plain JS and needs no build.
export default defineConfig({
  plugins: [wordpressReact(), react()],
  base: './',
  build: {
    outDir: 'resources',
    emptyOutDir: true,
    sourcemap: false,
    rollupOptions: {
      input: { admin: resolve(__dirname, 'assets/src/index.jsx') },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: 'chunks/[name]-[hash].js',
        assetFileNames: 'assets/[name][extname]',
      },
    },
  },
});
