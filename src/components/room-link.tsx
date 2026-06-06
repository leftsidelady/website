import Link from "next/link";
import { ArrowRight } from "lucide-react";

export function RoomLink({
  href,
  children
}: {
  href: string;
  children: React.ReactNode;
}) {
  return (
    <Link href={href} className="primary-link">
      {children}
      <ArrowRight aria-hidden size={18} />
    </Link>
  );
}
