import Link from "next/link";
import {
  Archive,
  BookOpen,
  Coffee,
  Feather,
  MailOpen,
  Mic2,
  PencilLine,
  Sparkles
} from "lucide-react";
import { PageTransition } from "@/components/page-transition";
import { books, notes, site } from "@/lib/site-data";

const storyRooms = [
  {
    id: "entrance",
    kicker: "午前5時、まだ街が静かなころ",
    title: site.title,
    text:
      "窓を少し開けると、やわらかい朝の光が入ってきます。ここは、左側の女が書いた手紙や、読んだ本の記録、30秒ほどの小さなラジオを置いている家です。",
    href: "/rooms/profile",
    label: "手紙を読む",
    icon: MailOpen,
    visual: "letter"
  },
  {
    id: "profile",
    kicker: "応接間",
    title: "初めて訪れてくれたあなたへ",
    text:
      "福岡で暮らしています。手紙を書くこと、ネットサーフィン、読書、外に出ること。好きなことをひとつずつ集めているうちに、この家ができました。",
    href: "/rooms/profile",
    label: "応接間へ入る",
    icon: Coffee,
    visual: "window"
  },
  {
    id: "letters",
    kicker: "書斎",
    title: "書いた手紙たち",
    text:
      "noteに置いている文章を、手紙の束のように並べました。気になる封筒があれば、そっと開いてみてください。",
    href: "/rooms/letters",
    label: "手紙の束を見る",
    icon: Feather,
    visual: "notes"
  },
  {
    id: "bookshelf",
    kicker: "本棚",
    title: "読んだ本の記録",
    text:
      "好きな本は、読み終わったあとも本棚のどこかで静かに光っている気がします。ここには、そんな本を並べています。",
    href: "/rooms/bookshelf",
    label: "本棚へ行く",
    icon: BookOpen,
    visual: "books"
  },
  {
    id: "radio",
    kicker: "ラジオ",
    title: "30秒ラジオ",
    text:
      "GRAVITYで、30秒ほどの小さなラジオを配信しています。その日に考えたことや、最近気になっていることを、短い声にしています。",
    href: "/rooms/radio",
    label: "ラジオを覗く",
    icon: Mic2,
    visual: "radio"
  },
  {
    id: "attic",
    kicker: "屋根裏部屋",
    title: "インターネットで拾ったもの",
    text:
      "気になった言葉、好きなもの、日々の端っこにあった小さな発見。整理されすぎていないものを、そのまま置いておく場所です。",
    href: "/rooms/attic",
    label: "屋根裏へ行く",
    icon: Archive,
    visual: "attic"
  }
];

export default function Home() {
  return (
    <PageTransition>
      <div className="nav-spacer" />
      <div className="story-scroll">
        <div className="story-dots" aria-label="ページ内ナビゲーション">
          {storyRooms.map((room) => (
            <a key={room.id} href={`#${room.id}`} aria-label={room.kicker} />
          ))}
        </div>
        <div className="scroll-cue" aria-hidden="true">
          scroll
        </div>

        {storyRooms.map((room, index) => {
          const Icon = room.icon;
          return (
            <section className="story-section" id={room.id} key={room.id}>
              <DeskScraps />
              <div className="container story-layout">
                <div>
                  <p className="story-kicker">{room.kicker}</p>
                  <div className="story-index">{String(index + 1).padStart(2, "0")}</div>
                  <h1 className="story-title">{room.title}</h1>
                  <p className="story-text">{room.text}</p>
                  <div className="mt-8 flex flex-wrap gap-3">
                    <Link className="primary-link" href={room.href}>
                      <Icon aria-hidden size={18} />
                      {room.label}
                    </Link>
                    {index === 0 ? (
                      <Link className="primary-link" href="/rooms/letters">
                        <PencilLine aria-hidden size={18} />
                        書斎へ行く
                      </Link>
                    ) : null}
                  </div>
                </div>
                <div className="story-visual">{renderVisual(room.visual)}</div>
              </div>
            </section>
          );
        })}
      </div>
    </PageTransition>
  );
}

function renderVisual(type: string) {
  if (type === "letter") {
    return (
      <div className="visual-collage">
        <span className="desk-piece piece-pencil" aria-hidden="true" />
        <span className="desk-piece piece-ring" aria-hidden="true" />
        <span className="desk-piece piece-stamp" aria-hidden="true" />
        <div className="paper-panel clutter-paper p-5 sm:p-8">
        <div className="relative grid gap-6 rounded-md bg-[#fffdf8]/80 p-6 sm:p-8">
          <div className="memo-tape w-fit">
            <Coffee aria-hidden size={17} />
            a small morning letter
          </div>
          <div className="grid gap-4 text-[1.02rem] leading-9 text-[var(--muted)]">
            <p>初めまして。</p>
            <p>
              大きな自己紹介を置くよりも、少しだけ手紙を読んでもらうような場所にしたいと思っています。
            </p>
            <p>
              気が向いた部屋から、ゆっくり覗いていってください。
              封筒の色も、本棚のほこりも、そのまま置いてあります。
            </p>
          </div>
          <p className="text-right text-sm text-[var(--muted)]">左側の女</p>
        </div>
        </div>
      </div>
    );
  }

  if (type === "window") {
    return (
      <div className="visual-collage">
        <span className="desk-piece piece-clip" aria-hidden="true" />
        <span className="desk-piece piece-ticket" aria-hidden="true" />
        <div className="paper-panel clutter-paper window-card p-5">
        <div className="window-scene">
          <div className="window-desk" />
          <div className="open-book" />
        </div>
        </div>
      </div>
    );
  }

  if (type === "notes") {
    return (
      <div className="visual-collage messy-stack">
        <span className="desk-piece piece-washi" aria-hidden="true" />
        <span className="desk-piece piece-ring" aria-hidden="true" />
        <div className="grid gap-3">
        {notes.slice(0, 3).map((note, index) => {
          const accents = ["accent-blue", "accent-orange", "accent-sage"];
          return (
            <Link
              className={`letter-card min-h-[138px] ${accents[index]}`}
              href="/rooms/letters"
              key={note.title}
            >
              <div className="mb-4 accent-mark" />
              <h2 className="text-lg font-semibold leading-relaxed">{note.title}</h2>
              <p className="small-note mt-2">{note.summary}</p>
            </Link>
          );
        })}
        </div>
      </div>
    );
  }

  if (type === "books") {
    return (
      <div className="visual-collage messy-stack">
        <span className="desk-piece piece-bookmark" aria-hidden="true" />
        <span className="desk-piece piece-pencil" aria-hidden="true" />
        <div className="grid gap-3">
        {books.slice(0, 3).map((book, index) => {
          const accents = ["accent-yellow", "accent-pink", "accent-blue"];
          return (
            <Link
              className={`book-card min-h-[136px] ${accents[index]}`}
              href="/rooms/bookshelf"
              key={book.title}
            >
              <div className="mb-4 accent-mark" />
              <p className="mb-1 text-sm text-[var(--muted)]">{book.author}</p>
              <h2 className="text-xl font-semibold leading-relaxed">{book.title}</h2>
            </Link>
          );
        })}
        </div>
      </div>
    );
  }

  if (type === "radio") {
    return (
      <div className="visual-collage grid place-items-center">
        <span className="desk-piece piece-ticket" aria-hidden="true" />
        <span className="desk-piece piece-ring" aria-hidden="true" />
        <div className="radio-shape" aria-label="水色のレトロラジオの装飾" />
      </div>
    );
  }

  return (
    <div className="visual-collage envelope-stack" aria-label="色とりどりの封筒">
      <span className="desk-piece piece-clip" aria-hidden="true" />
      <span className="desk-piece piece-washi" aria-hidden="true" />
      <div className="envelope one" />
      <div className="envelope two" />
      <div className="envelope three" />
      <div className="absolute bottom-4 left-6 right-6 rounded-lg border border-[var(--line)] bg-white/60 p-5">
        <div className="mb-3 flex items-center gap-2 text-[var(--muted)]">
          <Sparkles aria-hidden size={18} />
          attic notes
        </div>
        <p className="small-note">
          まだきれいに名前をつけられないものほど、後から大切になる気がしています。
        </p>
      </div>
    </div>
  );
}

function DeskScraps() {
  return (
    <div className="desk-scraps" aria-hidden="true">
      <span className="scrap scrap-note" />
      <span className="scrap scrap-tape" />
      <span className="scrap scrap-receipt" />
      <span className="scrap scrap-dot" />
      <span className="scrap scrap-line" />
    </div>
  );
}
