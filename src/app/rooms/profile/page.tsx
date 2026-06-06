import type { Metadata } from "next";
import { MapPin, Milk, PenLine, Sparkles } from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { RoomLink } from "@/components/room-link";
import { roomCtas, site } from "@/lib/site-data";

export const metadata: Metadata = {
  title: "初めて訪れてくれたあなたへ"
};

export default function ProfilePage() {
  const cta = roomCtas.profile;
  const Icon = cta.icon;

  return (
    <PageTransition>
      <div className="nav-spacer" />
      <article className="room-page">
        <header className="reading-width page-header">
          <p className="eyebrow">応接間</p>
          <h1 className="page-title">初めて訪れてくれたあなたへ</h1>
          <p className="lead">
            ここでは、履歴書のようなことよりも、日々の中で何を大切にしているかを少しだけ置いておきます。
          </p>
        </header>

        <section className="reading-width paper-panel p-6 sm:p-10">
          <div className="grid gap-8">
            <div className="grid gap-4 text-[1.02rem] leading-9 text-[var(--muted)]">
              <p>{site.owner}です。福岡で暮らしています。</p>
              <p>
                手紙を書くこと、ネットサーフィン、読書、外に出ることが好きです。
                好きなことをひとつずつ集めているうちに、ここに小さな家ができました。
              </p>
              <p>
                最近は、ミルクを飲んだときのほっとする感じや、歩くという行為が好きです。
                子どもたちと公園で追いかけっこをする時間も、暮らしの中の大事なページです。
              </p>
            </div>

            <div className="grid gap-3 sm:grid-cols-2">
              {[
                ["住んでいるところ", "福岡", MapPin],
                ["好きなこと", "手紙、読書、散歩、インターネット散歩", PenLine],
                ["最近の興味", "AIにシステム構築をしてもらうこと", Sparkles],
                ["好きな時間", "ミルクを飲んで、少しだけ落ち着く時間", Milk]
              ].map(([label, value, ItemIcon]) => (
                <div className="rounded-lg border border-[var(--line)] bg-white/45 p-4" key={label as string}>
                  <ItemIcon aria-hidden className="mb-3 text-[var(--blue)]" size={20} />
                  <p className="mb-1 text-sm text-[var(--muted)]">{label as string}</p>
                  <p className="leading-7">{value as string}</p>
                </div>
              ))}
            </div>

            <div>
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
