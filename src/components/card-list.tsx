import Link from "next/link";
import { groups, type Card } from "@/lib/cards";

export function CardList({ cards }: { cards: Card[] }) {
	return groups
		.map((group) => ({ group, items: cards.filter((card) => card.group === group) }))
		.filter(({ items }) => items.length > 0)
		.map(({ group, items }) => (
			<section key={group} className="mt-8">
				<h3 className="text-sm font-semibold text-muted">{group}</h3>
				<ul className="mt-2 divide-y divide-line border-y border-line">
					{items.map((card) => (
						<li key={card.topic}>
							<Link href={`/${card.framework}/${card.topic}`} className="group block py-3">
								<span className="font-medium group-hover:text-accent">{card.title}</span>
								<span className="block text-sm text-muted">{card.summary}</span>
							</Link>
						</li>
					))}
				</ul>
			</section>
		));
}
