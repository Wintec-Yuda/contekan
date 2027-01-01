import { getFrameworksWithCards } from "@/lib/cards";
import { normalize, type SearchItem } from "@/lib/search";

// Dibuat sekali saat build, lalu diambil browser ketika pencarian pertama kali dibuka.
export const dynamic = "force-static";

function readWords(source: string) {
	const body = source.slice(source.indexOf("\n};") + 3);
	return [...new Set(normalize(body).split(/[\s"'`,;[\]{}|]+/))].join(" ");
}

export async function GET() {
	const frameworks = await getFrameworksWithCards();
	const items = frameworks.flatMap((framework) =>
		framework.cards.map(
			({ topic, title, summary, keywords, source }): SearchItem => ({
				href: `/${framework.slug}/${topic}`,
				framework: framework.title,
				title,
				summary,
				keywords: keywords.join(", "),
				body: readWords(source),
			}),
		),
	);
	return Response.json(items);
}
