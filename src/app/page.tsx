import Link from "next/link";
import { CardList } from "@/components/card-list";
import { getFrameworksWithCards } from "@/lib/cards";

export default async function HomePage() {
	const available = await getFrameworksWithCards();

	return (
		<>
			<h1 className="text-3xl font-semibold tracking-tight">Cheatsheet kode per framework</h1>
			<p className="mt-2 text-muted">Salin, tempel, ganti nama modelnya.</p>
			{available.map(({ slug, title, cards }) => (
				<section key={slug} className="mt-10">
					<h2 className="text-xl font-semibold">
						<Link href={`/${slug}`} className="hover:text-accent">
							{title}
						</Link>
					</h2>
					<CardList cards={cards} />
				</section>
			))}
		</>
	);
}
