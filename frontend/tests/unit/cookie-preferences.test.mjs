import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import ts from 'typescript';

function moduleUrl(file, imports = {}) {
  let source = readFileSync(new URL(`../../lib/${file}.ts`, import.meta.url), 'utf8');
  for (const [specifier, url] of Object.entries(imports)) {
    source = source.replace(`'${specifier}'`, JSON.stringify(url));
  }
  const compiled = ts.transpileModule(source, { compilerOptions: { module: ts.ModuleKind.ESNext } }).outputText;
  return `data:text/javascript;base64,${Buffer.from(compiled).toString('base64')}`;
}

const preferencesUrl = moduleUrl('cookiePreferences');
const { FUNNEL_STORAGE_KEY, readCookieConsent, saveCookieConsent } = await import(preferencesUrl);
const { getStoredFunnelEvents, trackFunnelEvent } = await import(moduleUrl('analytics', { './cookiePreferences': preferencesUrl }));

test('optional tracking starts only after consent and is cleared on withdrawal', (t) => {
  const entries = new Map();
  const storage = {
    getItem: (key) => entries.get(key) ?? null,
    setItem: (key, value) => entries.set(key, value),
    removeItem: (key) => entries.delete(key),
  };
  t.mock.method(console, 'info', () => {});
  const originalWindow = globalThis.window;
  const originalStorage = globalThis.localStorage;
  globalThis.window = { localStorage: storage, location: { pathname: '/templates/29' }, dataLayer: [] };
  globalThis.localStorage = storage;
  t.after(() => {
    globalThis.window = originalWindow;
    globalThis.localStorage = originalStorage;
  });

  trackFunnelEvent('view_template');
  assert.equal(storage.getItem(FUNNEL_STORAGE_KEY), null);
  assert.deepEqual(window.dataLayer, []);

  saveCookieConsent('custom', true);
  trackFunnelEvent('view_template', { template_id: 29 });
  assert.equal(readCookieConsent().analytics, true);
  assert.equal(getStoredFunnelEvents()[0].payload.template_id, 29);
  assert.equal(window.dataLayer.length, 1);

  storage.setItem('auth_token', 'example');
  saveCookieConsent('refused', false);
  trackFunnelEvent('view_template');
  assert.equal(readCookieConsent().analytics, false);
  assert.equal(storage.getItem(FUNNEL_STORAGE_KEY), null);
  assert.equal(storage.getItem('auth_token'), 'example');
  assert.equal(window.dataLayer.length, 1);
});

test('retention rejects expired consent and removes old analytics when read', (t) => {
  const now = Date.now();
  const entries = new Map();
  const storage = {
    getItem: (key) => entries.get(key) ?? null,
    setItem: (key, value) => entries.set(key, value),
    removeItem: (key) => entries.delete(key),
  };
  t.mock.method(Date, 'now', () => now);
  const old = (days) => new Date(now - days * 86_400_000).toISOString();
  storage.setItem('frilo.cookie-consent.v1', JSON.stringify({
    version: 1, choice: 'accepted', preferences: { analytics: true }, updatedAt: old(180),
  }));
  assert.equal(readCookieConsent(storage), null);
  const previousWindow = globalThis.window;
  const previousStorage = globalThis.localStorage;
  globalThis.window = { localStorage: storage };
  globalThis.localStorage = storage;
  t.after(() => {
    globalThis.window = previousWindow;
    globalThis.localStorage = previousStorage;
  });
  saveCookieConsent('accepted', true, storage);
  assert.equal(readCookieConsent(storage)?.analytics, true);
  const event = { name: 'view_template', path: '/templates/29', payload: {} };
  storage.setItem(FUNNEL_STORAGE_KEY, JSON.stringify([
    { ...event, timestamp: old(90) },
    { ...event, timestamp: old(89) },
  ]));
  assert.equal(getStoredFunnelEvents().length, 1);
  assert.equal(JSON.parse(storage.getItem(FUNNEL_STORAGE_KEY))[0].timestamp, old(89));
});
