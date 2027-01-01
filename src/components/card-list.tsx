import Link from "next/link";
import { groupCards, type Card } from "@/lib/cards";

export function CardList({ cards }: { cards: Card[] }) {
	return groupCards(cards).map(({ group, items }) => (
		<section key={group} className="mt-8">
			<h3 className="font-semibold">{group}</h3>
			<ul className="mt-3 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
				{items.map((card) => (
					<li key={card.topic}>
						<Link href={`/${card.framework}/${card.topic}`} className="group block h-full rounded-lg border border-line bg-code p-4 hover:border-accent">
							<span className="font-medium group-hover:text-accent">{card.title}</span>
							<span className="mt-1 block text-sm text-muted">{card.summary}</span>
						</Link>
					</li>
				))}
			</ul>
		</section>
	));
}
