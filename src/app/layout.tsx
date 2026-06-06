import type { Metadata } from "next";
import "./globals.css";
import { site } from "@/lib/site-data";
import { SiteNav } from "@/components/site-nav";

export const metadata: Metadata = {
  title: {
    default: site.title,
    template: `%s | ${site.title}`
  },
  description: site.description,
  openGraph: {
    title: site.title,
    description: site.description,
    type: "website",
    locale: "ja_JP"
  }
};

export default function RootLayout({
  children
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="ja">
      <body>
        <div className="site-shell">
          <div className="morning-light" aria-hidden="true" />
          <SiteNav />
          <main>{children}</main>
        </div>
      </body>
    </html>
  );
}
