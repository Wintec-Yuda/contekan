import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { CardList } from "@/components/card-list";
import { getFrameworksWithCards } from "@/lib/cards";

export const dynamicParams = false;

export async function generateStaticParams() {
	return (await getFrameworksWithCards()).map(({ slug }) => ({ framework: slug }));
}

async function findFramework(params: PageProps<"/[framework]">["params"]) {
	const { framework } = await params;
	return (await getFrameworksWithCards()).find(({ slug }) => slug === framework);
}

export async function generateMetadata({ params }: PageProps<"/[framework]">): Promise<Metadata> {
	return { title: (await findFramework(params))?.title };
}

export default async function FrameworkPage({ params }: PageProps<"/[framework]">) {
	const framework = await findFramework(params);
	if (!framework) notFound();

	return (
		<div className="py-10">
			<h1 className="text-3xl font-semibold tracking-tight">{framework.title}</h1>
			<CardList cards={framework.cards} />
		</div>
	);
}
