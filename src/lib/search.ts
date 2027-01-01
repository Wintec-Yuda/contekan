export type SearchItem = {
	href: string;
	framework: string;
	title: string;
	summary: string;
	keywords: string;
	/** Kata-kata unik dari isi kartu, termasuk kodenya. */
	body: string;
};

/** Huruf kecil, dan tanda hubung atau kurung dianggap spasi: "One-to-Many" dan "sync()" tetap ketemu. */
export const normalize = (text: string) => text.toLowerCase().replace(/[-()]+/g, " ").trim();

// Makin besar makin atas. Judul selalu menang dari kata yang cuma lewat di isi kartu.
const weights = [
	["title", 10],
	["keywords", 6],
	["framework", 3],
	["summary", 2],
	["body", 1],
] as const;

/** Semua kata yang diketik harus ada di kartunya. Yang paling cocok di atas. */
export function searchCards(items: SearchItem[], query: string): SearchItem[] {
	const terms = normalize(query).split(/\s+/).filter(Boolean);
	if (terms.length === 0) return [];

	return items
		.map((item) => {
			const scores = terms.map((term) => weights.find(([field]) => normalize(item[field]).includes(term))?.[1] ?? 0);
			return { item, score: scores.includes(0) ? 0 : scores.reduce<number>((total, score) => total + score, 0) };
		})
		.filter(({ score }) => score > 0)
		.sort((a, b) => b.score - a.score)
		.map(({ item }) => item);
}
