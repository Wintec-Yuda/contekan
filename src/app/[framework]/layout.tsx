import { notFound } from "next/navigation";
import { CardNav } from "@/components/card-nav";
import { getFrameworksWithCards, groupCards } from "@/lib/cards";

export default async function FrameworkLayout({ children, params }: LayoutProps<"/[framework]">) {
	const { framework: slug } = await params;
	const framework = (await getFrameworksWithCards()).find((item) => item.slug === slug);
	if (!framework) notFound();

	const groups = groupCards(framework.cards).map(({ group, items }) => ({
		group,
		items: items.map(({ topic, title }) => ({ href: `/${slug}/${topic}`, title })),
	}));

	return (
		<div className="flex gap-10">
			<CardNav title={framework.title} groups={groups} />
			<div className="min-w-0 flex-1">{children}</div>
		</div>
	);
}
