import type { Metadata } from "next";
import { ExternalLink } from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { RoomLink } from "@/components/room-link";
import { notes, roomCtas } from "@/lib/site-data";

export const metadata: Metadata = {
  title: "書いた手紙たち"
};

export default function LettersPage() {
  const cta = roomCtas.letters;
  const Icon = cta.icon;

  return (
    <PageTransition>
      <div className="nav-spacer" />
      <article className="room-page">
        <header className="reading-width page-header">
          <p className="eyebrow">書斎</p>
          <h1 className="page-title">書いた手紙たち</h1>
          <p className="lead">
            noteに置いている文章を、手紙の束のように並べました。
            気になる封筒があれば、そっと開いてみてください。
          </p>
        </header>

        <section className="container">
          <div className="grid gap-4 md:grid-cols-2">
            {notes.map((note) => (
              <a
                href={note.url}
                target="_blank"
                rel="noreferrer"
                className={`letter-card accent-${note.color}`}
                key={note.url}
              >
                <div className="mb-6 flex items-start justify-between gap-4">
                  <div className="accent-mark" />
                  <ExternalLink aria-hidden size={18} className="text-[var(--muted)]" />
                </div>
                <h2 className="mb-3 text-xl font-semibold leading-relaxed">{note.title}</h2>
                <p className="small-note">{note.summary}</p>
              </a>
            ))}
          </div>
          <div className="mt-10">
            <RoomLink href={cta.href}>
              <Icon aria-hidden size={18} />
              {cta.label}
            </RoomLink>
          </div>
        </section>
      </article>
    </PageTransition>
  );
}
