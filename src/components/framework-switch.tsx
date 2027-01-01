import Link from "next/link";

type Props = { topic: string; current: string; frameworks: { slug: string; title: string }[] };

/** Kartu dengan kebutuhan yang sama di framework lain. Tidak tampil kalau baru ada di satu framework. */
export function FrameworkSwitch({ topic, current, frameworks }: Props) {
	if (frameworks.length < 2) return null;

	return (
		<nav aria-label="Pindah framework" className="mt-5 flex flex-wrap gap-2">
			{frameworks.map(({ slug, title }) => (
				<Link
					key={slug}
					href={`/${slug}/${topic}`}
					aria-current={slug === current ? "page" : undefined}
					className="flex min-h-10 items-center rounded-lg border border-line px-4 text-sm font-medium text-muted hover:border-accent hover:text-fg aria-[current=page]:border-accent aria-[current=page]:bg-accent-soft aria-[current=page]:text-accent"
				>
					{title}
				</Link>
			))}
		</nav>
	);
}
