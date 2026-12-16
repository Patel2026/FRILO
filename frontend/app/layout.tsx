import type { Metadata } from "next";
import "./globals.css";
import { ClientLayout } from "@/components/layout/ClientLayout";
import { deliveryPromise, launchOfferLabel } from '@/lib/launchOffer';
import { absoluteUrl, siteConfig } from '@/lib/seo';

export function generateMetadata(): Metadata {
  const description = `${launchOfferLabel}. ${deliveryPromise}`;

  return {
    metadataBase: new URL(siteConfig.url),
    title: {
      default: siteConfig.defaultTitle,
      template: '%s | FRILO',
    },
    description,
    alternates: {
      canonical: absoluteUrl('/'),
    },
    icons: {
      icon: [
        { url: '/favicon.ico', sizes: 'any' },
        { url: '/favicon.png', type: 'image/png' },
      ],
      shortcut: '/favicon.ico',
      apple: '/icon.png',
    },
    openGraph: {
      title: siteConfig.defaultTitle,
      description,
      url: absoluteUrl('/'),
      siteName: siteConfig.name,
      type: 'website',
      locale: 'fr_FR',
    },
    twitter: {
      card: 'summary_large_image',
      title: siteConfig.defaultTitle,
      description,
    },
  };
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="fr">
      <body className="min-h-screen bg-white font-sans antialiased flex flex-col">
        <ClientLayout>{children}</ClientLayout>
      </body>
    </html>
  );
}
