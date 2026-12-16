const CONSENT_STORAGE_KEY = 'frilo.cookie-consent.v1';
export const FUNNEL_STORAGE_KEY = 'frilo.analytics.funnel.v1';
export const OPEN_COOKIE_PREFERENCES = 'frilo:open-cookie-preferences';
export const CONSENT_RETENTION_DAYS = 180;
export const FUNNEL_RETENTION_DAYS = 90;

export function isWithinRetention(timestamp: unknown, days: number): boolean {
  if (typeof timestamp !== 'string') return false;
  const age = Date.now() - Date.parse(timestamp);
  return age >= 0 && age < days * 86_400_000;
}

export function readCookieConsent(storage?: Storage): { choice: string; analytics: boolean } | null {
  try {
    const raw = (storage ?? window.localStorage).getItem(CONSENT_STORAGE_KEY);
    const saved = raw ? JSON.parse(raw) : null;
    if (saved?.version !== 1 || !['accepted', 'refused', 'custom'].includes(saved.choice)
      || !isWithinRetention(saved.updatedAt, CONSENT_RETENTION_DAYS)) {
      return null;
    }

    return {
      choice: saved.choice,
      analytics: saved.choice !== 'refused' && saved.preferences?.analytics === true,
    };
  } catch {
    return null;
  }
}

export function saveCookieConsent(choice: 'accepted' | 'refused' | 'custom', analytics: boolean, storage?: Storage): void {
  const browserStorage = storage ?? window.localStorage;
  const allowAnalytics = choice !== 'refused' && analytics;
  browserStorage.setItem(CONSENT_STORAGE_KEY, JSON.stringify({
    version: 1,
    choice,
    preferences: { necessary: true, analytics: allowAnalytics },
    updatedAt: new Date(Date.now()).toISOString(),
  }));

  if (!allowAnalytics) {
    browserStorage.removeItem(FUNNEL_STORAGE_KEY);
  }
}

export function isCookieConsentStorageEvent(key: string | null): boolean {
  return key === CONSENT_STORAGE_KEY || key === null;
}
