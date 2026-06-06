import type { Metadata } from "next";
import { Archive } from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { RoomLink } from "@/components/room-link";
import { littleFinds, roomCtas } from "@/lib/site-data";

export const metadata: Metadata = {
  title: "インターネットで拾ったもの"
};

export default function AtticPage() {
  const cta = roomCtas.attic;
  const Icon = cta.icon;

  return (
    <PageTransition>
      <div className="nav-spacer" />
      <article className="room-page">
        <header className="reading-width page-header">
          <p className="eyebrow">屋根裏部屋</p>
          <h1 className="page-title">インターネットで拾ったもの</h1>
          <p className="lead">
            整理されすぎていないものを置いておく場所です。
            気になった言葉、好きなもの、日々の端っこにあった小さな発見をしまっています。
          </p>
        </header>

        <section className="reading-width paper-panel p-6 sm:p-10">
          <div className="grid gap-7">
            <div className="memo-tape w-fit">
              <Archive aria-hidden size={17} />
              attic notes
            </div>
            <ul className="soft-list">
              {littleFinds.map((find) => (
                <li key={find}>{find}</li>
              ))}
            </ul>
            <p className="small-note">
              ここは、まだきれいに名前をつけられないもののための場所です。
              たぶん、そういうものほど後から大切になる気がしています。
            </p>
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
