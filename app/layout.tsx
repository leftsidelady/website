import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "左側の窓｜leftside - window",
  description: "左側の女が文章や日記、写真を置いている小さな個人サイトです。",
  openGraph: {
    title: "左側の窓｜leftside - window",
    description: "インターネットの左側にひらいた、小さな個人サイト。",
    type: "website",
  },
  twitter: {
    card: "summary_large_image",
    title: "左側の窓｜leftside - window",
    description: "インターネットの左側にひらいた、小さな個人サイト。",
  },
  icons: {
    icon: "/favicon.svg",
    shortcut: "/favicon.svg",
  },
};

export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="ja">
      <body>{children}</body>
    </html>
  );
}
