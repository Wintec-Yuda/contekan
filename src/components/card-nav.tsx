"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useRef } from "react";

type Props = { title: string; groups: { group: string; items: { href: string; title: string }[] }[] };

/** Daftar semua kartu di samping, khusus layar lebar. Di ponsel dipakai tautan "Semua kartu" dan pencarian. */
export function CardNav({ title, groups }: Props) {
	const current = usePathname().replace(/\/$/, "");

	const nav = useRef<HTMLElement>(null);

	// Daftarnya lebih panjang dari layar, jadi digulir sampai kartu yang dibuka terlihat. Halamannya sendiri tidak ikut bergeser.
	useEffect(() => {
		const link = nav.current?.querySelector<HTMLElement>("[aria-current=page]");
		if (!nav.current || !link) return;
		const box = nav.current.getBoundingClientRect();
		const { top, bottom } = link.getBoundingClientRect();
		if (top < box.top || bottom > box.bottom) nav.current.scrollTop += top - box.top - box.height / 2;
	}, [current]);

	return (
		<nav ref={nav} aria-label={`Kartu ${title}`} className="sticky top-14 hidden max-h-[calc(100dvh-3.5rem)] w-56 shrink-0 self-start overflow-y-auto py-10 lg:block">
			{groups.map(({ group, items }) => (
				<div key={group} className="mb-6">
					<p className="px-3 text-sm font-semibold">{group}</p>
					<ul className="mt-1">
						{items.map((item) => (
							<li key={item.href}>
								<Link
									href={item.href}
									aria-current={item.href === current ? "page" : undefined}
									className="block rounded-md px-3 py-1.5 text-sm text-muted hover:text-fg aria-[current=page]:bg-accent-soft aria-[current=page]:font-medium aria-[current=page]:text-accent"
								>
									{item.title}
								</Link>
							</li>
						))}
					</ul>
				</div>
			))}
		</nav>
	);
}
