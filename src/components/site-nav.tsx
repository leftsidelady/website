"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { Menu, X } from "lucide-react";
import { useState } from "react";
import { rooms, site } from "@/lib/site-data";

export function SiteNav() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);

  return (
    <header className="fixed left-0 right-0 top-0 z-50 border-b border-[rgba(61,58,54,0.1)] bg-[rgba(250,248,242,0.78)] backdrop-blur-md">
      <nav className="container flex min-h-[72px] items-center justify-between gap-4">
        <Link
          href="/"
          className="group inline-flex items-center gap-3"
          onClick={() => setOpen(false)}
        >
          <span className="grid h-10 w-10 place-items-center rounded-full border border-[rgba(61,58,54,0.14)] bg-white/60 text-sm">
            5
          </span>
          <span>
            <span className="block text-sm text-[var(--muted)]">left side letter</span>
            <span className="block font-semibold">{site.title}</span>
          </span>
        </Link>

        <button
          type="button"
          className="grid h-11 w-11 place-items-center rounded-full border border-[rgba(61,58,54,0.16)] bg-white/70 md:hidden"
          aria-label={open ? "メニューを閉じる" : "メニューを開く"}
          aria-expanded={open}
          onClick={() => setOpen((value) => !value)}
        >
          {open ? <X aria-hidden size={20} /> : <Menu aria-hidden size={20} />}
        </button>

        <div
          className={`absolute left-3 right-3 top-[76px] grid gap-1 rounded-lg border border-[rgba(61,58,54,0.12)] bg-[rgba(255,252,245,0.96)] p-2 shadow-xl md:static md:flex md:border-0 md:bg-transparent md:p-0 md:shadow-none ${
            open ? "grid" : "hidden md:flex"
          }`}
        >
          {rooms.map((room) => {
            const active = pathname === room.href;
            const Icon = room.icon;
            return (
              <Link
                key={room.href}
                href={room.href}
                onClick={() => setOpen(false)}
                className={`inline-flex min-h-11 items-center gap-2 rounded-full px-3 text-sm transition hover:bg-white/70 ${
                  active ? "bg-white/80 text-[var(--ink)]" : "text-[var(--muted)]"
                }`}
              >
                <Icon aria-hidden size={16} />
                {room.label}
              </Link>
            );
          })}
        </div>
      </nav>
    </header>
  );
}
