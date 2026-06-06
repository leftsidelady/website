import type { Metadata } from "next";
import { Quote } from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { RoomLink } from "@/components/room-link";
import { books, roomCtas } from "@/lib/site-data";

export const metadata: Metadata = {
  title: "読んだ本の記録"
};

export default function BookshelfPage() {
  const cta = roomCtas.bookshelf;
  const Icon = cta.icon;

  return (
    <PageTransition>
      <div className="nav-spacer" />
      <article className="room-page">
        <header className="reading-width page-header">
          <p className="eyebrow">本棚</p>
          <h1 className="page-title">読んだ本の記録</h1>
          <p className="lead">
            好きな本は、読み終わったあとも本棚のどこかで静かに光っている気がします。
            ここには、そんな本を並べています。
          </p>
        </header>

        <section className="container">
          <div className="grid gap-4 lg:grid-cols-2">
            {books.map((book, index) => {
              const accents = ["accent-yellow", "accent-blue", "accent-sage", "accent-orange", "accent-pink"];
              return (
                <div className={`book-card ${accents[index % accents.length]}`} key={book.title}>
                  <div className="mb-5 flex items-center justify-between">
                    <Quote aria-hidden size={20} className="text-[var(--muted)]" />
                    <div className="accent-mark" />
                  </div>
                  <p className="mb-1 text-sm text-[var(--muted)]">{book.author}</p>
                  <h2 className="mb-4 text-2xl font-semibold leading-relaxed">{book.title}</h2>
                  <p className="small-note">{book.impression}</p>
                </div>
              );
            })}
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
