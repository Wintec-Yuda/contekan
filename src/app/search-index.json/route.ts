import { readFile } from "node:fs/promises";
import path from "node:path";
import { getFrameworksWithCards } from "@/lib/cards";
import { normalize, type SearchItem } from "@/lib/search";

// Dibuat sekali saat build, lalu diambil browser ketika pencarian pertama kali dibuka.
export const dynamic = "force-static";

async function readWords(framework: string, topic: string) {
	const source = await readFile(path.join(process.cwd(), "src/content", framework, `${topic}.mdx`), "utf8");
	const body = source.slice(source.indexOf("\n};") + 3);
	return [...new Set(normalize(body).split(/[\s"'`,;[\]{}|]+/))].join(" ");
}

export async function GET() {
	const frameworks = await getFrameworksWithCards();
	const items = await Promise.all(
		frameworks.flatMap((framework) =>
			framework.cards.map(
				async ({ topic, title, summary, keywords }): Promise<SearchItem> => ({
					href: `/${framework.slug}/${topic}`,
					framework: framework.title,
					title,
					summary,
					keywords: keywords.join(", "),
					body: await readWords(framework.slug, topic),
				}),
			),
		),
	);
	return Response.json(items);
}
