"use client"

import { useEffect, useState, useSyncExternalStore } from 'react';
import Link from 'next/link';
import { cn } from '@/lib/utils';
import { isCookieConsentStorageEvent, OPEN_COOKIE_PREFERENCES, readCookieConsent, saveCookieConsent } from '@/lib/cookiePreferences';

const PREFERENCE_ITEMS = [
  {
    key: 'necessary',
    title: 'Cookies nécessaires',
    description: 'Indispensables au fonctionnement, à la sécurité et à la mémorisation de votre choix.',
    locked: true,
  },
  {
    key: 'analytics',
    title: 'Mesure d’audience',
    description: 'Conserve les étapes de navigation dans ce navigateur.',
    locked: false,
  },
] as const;

function hasExistingConsent() {
  return readCookieConsent() !== null;
}

function subscribeToConsent(onChange: () => void) {
  const onStorage = (event: StorageEvent) => {
    if (isCookieConsentStorageEvent(event.key)) {
      onChange();
    }
  };
  window.addEventListener('storage', onStorage);
  return () => window.removeEventListener('storage', onStorage);
}

function getServerConsent() {
  return false;
}

export function CookieConsentBanner() {
  // Match the server snapshot during hydration, then read browser storage.
  const existingConsent = useSyncExternalStore(subscribeToConsent, hasExistingConsent, getServerConsent);
  const [dismissed, setDismissed] = useState(false);
  const [reopened, setReopened] = useState(false);
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [analytics, setAnalytics] = useState(false);

  useEffect(() => {
    const openPreferences = () => {
      setAnalytics(readCookieConsent()?.analytics ?? false);
      setReopened(true);
      setSettingsOpen(true);
    };
    window.addEventListener(OPEN_COOKIE_PREFERENCES, openPreferences);
    return () => window.removeEventListener(OPEN_COOKIE_PREFERENCES, openPreferences);
  }, []);

  if (!reopened && (dismissed || existingConsent)) {
    return null;
  }

  const save = (choice: 'accepted' | 'refused' | 'custom', allowAnalytics: boolean) => {
    try {
      saveCookieConsent(choice, allowAnalytics);
    } catch {
      // When browser storage is unavailable, let the visitor dismiss the banner.
    }
    setDismissed(true);
    setReopened(false);
    setSettingsOpen(false);
  };

  return (
    <section
      aria-label="Préférences de cookies"
      className={cn(
        "fixed inset-x-0 bottom-0 z-[120] border-t border-black bg-white px-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-2.5 text-black shadow-[0_-12px_36px_rgba(15,23,42,0.14)] md:px-6 md:pb-4 md:pt-4"
      )}
    >
      <div
        className={cn(
          "mx-auto flex w-full max-w-[1360px] flex-col gap-3 lg:grid lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:gap-4",
          settingsOpen && "max-h-[76dvh] max-h-[76svh] overflow-hidden lg:items-start"
        )}
      >
        <div
          className={cn(
            "min-h-0 max-w-4xl pr-1",
            settingsOpen && "max-h-[calc(76dvh-8rem)] max-h-[calc(76svh-8rem)] overflow-y-auto overscroll-contain lg:max-h-[64dvh] lg:max-h-[64svh]"
          )}
        >
          <p className="text-pretty text-[13px] leading-5 text-slate-900 md:text-sm md:leading-6">
            FRILO utilise des cookies et des stockages nécessaires à ses fonctionnalités. Vous pouvez aussi autoriser la mesure facultative de votre parcours. Consultez notre{' '}
            <Link href="/cookies" className="font-semibold underline underline-offset-4">politique de cookies</Link>{' '}
            et notre{' '}
            <Link href="/confidentialite" className="font-semibold underline underline-offset-4">politique de confidentialité</Link>.
          </p>

          {settingsOpen && (
            <div className="mt-3 grid border border-slate-200 bg-slate-50 md:grid-cols-2">
              {PREFERENCE_ITEMS.map((item) => {
                const active = item.locked || analytics;

                return (
                  <button
                    key={item.key}
                    type="button"
                    onClick={() => setAnalytics((current) => !current)}
                    disabled={item.locked}
                    aria-pressed={active}
                    className={cn(
                      "flex min-h-[96px] flex-col border-b border-slate-200 p-3 text-left last:border-b-0 md:min-h-[104px] md:border-b-0 md:border-r md:last:border-r-0",
                      item.locked ? "cursor-not-allowed bg-white" : "bg-white transition-colors hover:bg-slate-100"
                    )}
                  >
                    <span className="flex items-start justify-between gap-4">
                      <span className="text-sm font-black text-black">{item.title}</span>
                      <span
                        aria-hidden="true"
                        className={cn(
                          "mt-0.5 flex h-6 w-10 shrink-0 items-center rounded-full border p-0.5 transition-colors",
                          active ? "border-black bg-black" : "border-slate-300 bg-white"
                        )}
                      >
                        <span
                          className={cn(
                            "h-4 w-4 rounded-full bg-white transition-transform",
                            active ? "translate-x-4" : "bg-slate-300"
                          )}
                        />
                      </span>
                    </span>
                    <span className="mt-2 text-xs leading-5 text-slate-600">{item.description}</span>
                    {item.locked && <span className="mt-auto pt-2 text-xs font-black text-slate-500">Toujours actif</span>}
                  </button>
                );
              })}
            </div>
          )}
        </div>

        <div className="grid shrink-0 grid-cols-2 gap-2 border-t border-slate-200 bg-white pt-2 sm:grid-cols-[auto_auto_auto] sm:items-center md:gap-2 lg:justify-end lg:border-t-0 lg:pt-0">
          <button
            type="button"
            onClick={() => save('accepted', true)}
            className="inline-flex min-h-11 items-center justify-center bg-[#333333] px-4 text-xs font-semibold uppercase tracking-[0.08em] text-white transition-colors hover:bg-black focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 md:px-6"
          >
            Accepter
          </button>
          <button
            type="button"
            onClick={() => save('refused', false)}
            className="inline-flex min-h-11 items-center justify-center bg-[#333333] px-4 text-xs font-semibold uppercase tracking-[0.08em] text-white transition-colors hover:bg-black focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 md:px-6"
          >
            Tout refuser
          </button>
          {settingsOpen ? (
            <button
              type="button"
              onClick={() => save('custom', analytics)}
              className="col-span-2 inline-flex min-h-11 items-center justify-center border border-black px-4 text-xs font-semibold uppercase tracking-[0.08em] text-black transition-colors hover:bg-black hover:text-white focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 sm:col-span-1 md:px-6"
            >
              Enregistrer
            </button>
          ) : (
            <button
              type="button"
              onClick={() => setSettingsOpen(true)}
              className="col-span-2 inline-flex min-h-11 items-center justify-center px-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#333333] underline underline-offset-4 transition-colors hover:text-black focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 sm:col-span-1"
            >
              Gérer les paramètres
            </button>
          )}
        </div>
      </div>
    </section>
  );
}
