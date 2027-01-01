import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { CardContents } from "@/components/card-contents";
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
		<article className="py-8 sm:py-10 xl:grid xl:grid-cols-[minmax(0,1fr)_11rem] xl:gap-x-10">
			<header className="max-w-4xl">
				<Link href={`/${framework.slug}`} className="inline-flex min-h-10 items-center text-sm text-accent hover:underline lg:hidden">
					← Semua kartu {framework.title}
				</Link>
				<h1 className="text-3xl font-semibold tracking-tight">{card.title}</h1>
				<p className="mt-2 text-muted">{card.summary}</p>
				<FrameworkSwitch topic={card.topic} current={framework.slug} frameworks={sameTopic} />
			</header>
			<CardContents headings={card.headings} />
			<div className="card-body mt-8 max-w-4xl min-w-0">
				<Content />
			</div>
			<footer className="mt-10 flex max-w-4xl flex-wrap gap-x-6 gap-y-1 border-t border-line pt-4 text-sm text-muted xl:col-start-1">
				<span>Dites di {card.tested}</span>
				<a href={card.docs} target="_blank" rel="noreferrer" className="text-accent underline underline-offset-4">
					Dokumentasi resmi
				</a>
			</footer>
		</article>
	);
}
