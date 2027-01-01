import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { FrameworkSwitch } from "@/components/framework-switch";
import { getFrameworksWithCards } from "@/lib/cards";

export const dynamicParams = false;

export async function generateStaticParams() {
	return (await getFrameworksWithCards()).flatMap(({ cards }) => cards.map(({ framework, topic }) => ({ framework, topic })));
}

async function findCard(params: PageProps<"/[framework]/[topic]">["params"]) {
	const slugs = await params;
	const frameworks = await getFrameworksWithCards();
	const framework = frameworks.find(({ slug }) => slug === slugs.framework);
	const card = framework?.cards.find(({ topic }) => topic === slugs.topic);
	if (!framework || !card) return null;
	const sameTopic = frameworks.filter(({ cards }) => cards.some(({ topic }) => topic === card.topic)).map(({ slug, title }) => ({ slug, title }));
	return { framework, card, sameTopic };
}

export async function generateMetadata({ params }: PageProps<"/[framework]/[topic]">): Promise<Metadata> {
	const found = await findCard(params);
	return found ? { title: `${found.card.title} di ${found.framework.title}`, description: found.card.summary } : {};
}

export default async function CardPage({ params }: PageProps<"/[framework]/[topic]">) {
	const found = await findCard(params);
	if (!found) notFound();
	const { framework, card, sameTopic } = found;
	const { Content } = card;

	return (
		<article>
			<Link href={`/${framework.slug}`} className="text-sm text-muted hover:text-accent">
				{framework.title}
			</Link>
			<h1 className="mt-1 text-3xl font-semibold tracking-tight">{card.title}</h1>
			<p className="mt-2 text-muted">{card.summary}</p>
			<FrameworkSwitch topic={card.topic} current={framework.slug} frameworks={sameTopic} />
			<div className="card-body mt-8">
				<Content />
			</div>
			<footer className="mt-10 flex flex-wrap gap-x-6 gap-y-1 border-t border-line pt-4 text-sm text-muted">
				<span>Dites di {card.tested}</span>
				<a href={card.docs} target="_blank" rel="noreferrer" className="text-accent underline underline-offset-4">
					Dokumentasi resmi
				</a>
			</footer>
		</article>
	);
}
