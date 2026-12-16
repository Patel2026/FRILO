import type { ReactNode } from 'react';
import Link from 'next/link';

export function LegalPage({ title, intro, children }: { title: string; intro: string; children: ReactNode }) {
  return (
    <article>
      <header className="bg-black px-5 pb-12 pt-32 text-white md:pt-36">
        <div className="mx-auto max-w-4xl">
          <h1 className="text-4xl font-black md:text-6xl">{title}</h1>
          <p className="mt-5 max-w-2xl text-base leading-7 text-white/75">{intro}</p>
        </div>
      </header>
      <div className="mx-auto max-w-4xl space-y-8 px-5 py-12 text-base leading-7 text-slate-700">
        {children}
        <nav aria-label="Documents légaux" className="flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-200 pt-6 font-semibold text-slate-950">
          <Link className="underline" href="/mentions-legales">Mentions légales</Link>
          <Link className="underline" href="/cgu">CGU / CGV</Link>
          <Link className="underline" href="/confidentialite">Confidentialité</Link>
          <Link className="underline" href="/cookies">Cookies</Link>
        </nav>
      </div>
    </article>
  );
}

export function LegalSection({ title, children }: { title: string; children: ReactNode }) {
  return (
    <section className="space-y-3">
      <h2 className="text-xl font-black text-slate-950">{title}</h2>
      {children}
    </section>
  );
}
