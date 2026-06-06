import {
  BookOpen,
  Feather,
  Home,
  Mail,
  Mic2,
  Radio,
  Sparkles,
  Stars
} from "lucide-react";

export const site = {
  title: "午前5時に愛を込めて、",
  owner: "左側の女",
  description:
    "福岡で暮らす左側の女が、手紙、読書、note、30秒ラジオ、インターネット散歩の記録を置いている小さな家です。"
};

export const rooms = [
  {
    href: "/",
    label: "玄関",
    title: "午前5時の玄関",
    icon: Home
  },
  {
    href: "/rooms/profile",
    label: "応接間",
    title: "初めて訪れてくれたあなたへ",
    icon: Mail
  },
  {
    href: "/rooms/letters",
    label: "書斎",
    title: "書いた手紙たち",
    icon: Feather
  },
  {
    href: "/rooms/bookshelf",
    label: "本棚",
    title: "読んだ本の記録",
    icon: BookOpen
  },
  {
    href: "/rooms/radio",
    label: "ラジオ",
    title: "30秒ラジオ",
    icon: Radio
  },
  {
    href: "/rooms/attic",
    label: "屋根裏",
    title: "インターネットで拾ったもの",
    icon: Stars
  }
];

export const notes = [
  {
    title: "左側の女、という生き方",
    url: "https://note.com/leftsidelady/n/n749fcf3b66a4",
    summary:
      "名前に込めた距離感と、自分の立つ場所について。最初に読んでもらう手紙として置いておきたい文章です。",
    color: "blue"
  },
  {
    title: "私の夏が夏だった頃。",
    url: "https://note.com/leftsidelady/n/n29bfd2c75cef",
    summary:
      "季節の記憶をそっとたぐるような一篇。夏の眩しさより、あとから残る体温に近い文章です。",
    color: "orange"
  },
  {
    title: "悪魔のトースト",
    url: "https://note.com/leftsidelady/n/n2087e114d05d",
    summary:
      "日常の中でふと出会う、少しおかしくて愛しいもの。台所の匂いがする小さな記録です。",
    color: "pink"
  },
  {
    title: "我が子の発達障害を受け入れるということ",
    url: "https://note.com/leftsidelady/n/n8050e985190c",
    summary:
      "簡単には言い切れない気持ちを、急がずに言葉へ置いていく文章です。",
    color: "sage"
  },
  {
    title: "自分の顔が好きという話",
    url: "https://note.com/leftsidelady/n/n952598ef2929",
    summary:
      "自分を見るまなざしを、少しだけやわらかくするための手紙です。",
    color: "yellow"
  },
  {
    title: "自分の人生の中で1番幸せなのは今だと思いながら生きたい。",
    url: "https://note.com/leftsidelady/n/ncbee827caedd",
    summary:
      "今を雑に扱わないための覚え書き。静かな決意が残る文章です。",
    color: "blue"
  },
  {
    title: "値上がりしてない店舗なんてない",
    url: "https://note.com/leftsidelady/n/nb77bb7445444",
    summary:
      "暮らしの変化を見つめながら、それでも生活の中にある小さな灯りを探しています。",
    color: "orange"
  },
  {
    title: "寂しい人へ",
    url: "https://note.com/leftsidelady/n/n7c0d890ec9cf",
    summary:
      "寂しさを否定せず、隣に座るように書かれた文章です。",
    color: "sage"
  },
  {
    title: "小学生の頃の大冒険の話を聞いてほしい。",
    url: "https://note.com/leftsidelady/n/n17862af532e9",
    summary:
      "子どもの頃の体温をそのまま包んだような、少し笑えて大切な記憶です。",
    color: "pink"
  },
  {
    title: "卒園式と卒園式",
    url: "https://note.com/leftsidelady/n/nbc74adf350e7",
    summary:
      "節目の日に生まれる言葉を、静かに受け止めている手紙です。",
    color: "yellow"
  }
];

export const books = [
  {
    title: "100万回生きたねこ",
    author: "佐野洋子",
    impression:
      "とにかく1番好きで、ずっと大切にしたい絵本。無敵だったねこが最後にたどり着く感情が、切なくて愛おしいです。"
  },
  {
    title: "フライ、ダディ、フライ",
    author: "金城一紀",
    impression:
      "高校生の頃を語る上で外せない一冊。甘酸っぱくて特別な日々が、青春の輪郭を思い出させてくれます。"
  },
  {
    title: "ウェハースの椅子",
    author: "江國香織",
    impression:
      "母から小包に入って届いた思い出の本。恋に胸を焦がすことの切なさを、思い知らされた作品です。"
  },
  {
    title: "死神の精度",
    author: "伊坂幸太郎",
    impression:
      "淡々と人間を見守る死神の視点が、ユーモラスであたたかい短編集。読みやすさも好きなポイントです。"
  },
  {
    title: "博士の愛した数式",
    author: "小川洋子",
    impression:
      "日常の中にひっそりある数字の美しさに気づかせてくれた本。静かな緊張感のある日々が描かれています。"
  },
  {
    title: "マチルダは小さな大天才",
    author: "ロアルド・ダール",
    impression:
      "小学生の頃に何度も読みたくて手に取った作品。読書を楽しむきっかけをくれた、大好きなお話です。"
  },
  {
    title: "四畳半タイムマシンブルース",
    author: "森見登美彦",
    impression:
      "青春の2日間を描いた、ぎゅっと詰まったドタバタSFコメディ。タイムマシンの予習にもおすすめです。"
  }
];

export const littleFinds = [
  "朝の散歩で見つけた、まだ名前を知らない花",
  "青信号よりも前向き、という好きな言葉",
  "子どもたちと公園で追いかけっこをしたあとの息切れ",
  "ミルクを飲んだ時の、ほっとする感じ",
  "AIにシステム構築をしてもらうことへの好奇心",
  "きれいな封筒や、使い道を決めていない紙"
];

export const radioThemes = [
  "最近考えたこと",
  "読んだ本の余韻",
  "外に出た日のこと",
  "家事の途中で浮かんだ言葉",
  "インターネット散歩で見つけたもの"
];

export const roomCtas = {
  profile: {
    href: "/rooms/letters",
    label: "書斎へ行く",
    icon: Feather
  },
  letters: {
    href: "/rooms/bookshelf",
    label: "本棚へ行く",
    icon: BookOpen
  },
  bookshelf: {
    href: "/rooms/radio",
    label: "ラジオへ行く",
    icon: Mic2
  },
  radio: {
    href: "/rooms/attic",
    label: "屋根裏へ行く",
    icon: Sparkles
  },
  attic: {
    href: "/",
    label: "玄関へ戻る",
    icon: Home
  }
};
