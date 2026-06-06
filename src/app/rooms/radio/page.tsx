import type { Metadata } from "next";
import { Radio } from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { RoomLink } from "@/components/room-link";
import { radioThemes, roomCtas } from "@/lib/site-data";

export const metadata: Metadata = {
  title: "30秒ラジオ"
};

export default function RadioPage() {
  const cta = roomCtas.radio;
  const Icon = cta.icon;

  return (
    <PageTransition>
      <div className="nav-spacer" />
      <article className="room-page">
        <header className="reading-width page-header">
          <p className="eyebrow">ラジオ</p>
          <h1 className="page-title">30秒ラジオ</h1>
          <p className="lead">
            GRAVITYで、30秒ほどの小さなラジオを配信しています。
            その日に考えたことや、最近気になっていることを、短い声にしています。
          </p>
        </header>

        <section className="container grid items-center gap-10 lg:grid-cols-[0.9fr_1.1fr]">
          <div className="grid place-items-center">
            <div className="radio-shape" aria-label="水色のレトロラジオの装飾" />
          </div>
          <div className="paper-panel p-6 sm:p-10">
            <div className="grid gap-7">
              <div className="memo-tape w-fit">
                <Radio aria-hidden size={17} />
                quiet broadcast
              </div>
              <p className="lead">
                音は、ここではまだ鳴りません。
                けれど、話したいことのメモだけ先に置いておきます。
              </p>
              <ul className="soft-list">
                {radioThemes.map((theme) => (
                  <li key={theme}>{theme}</li>
                ))}
              </ul>
              <RoomLink href={cta.href}>
                <Icon aria-hidden size={18} />
                {cta.label}
              </RoomLink>
            </div>
          </div>
        </section>
      </article>
    </PageTransition>
  );
}
