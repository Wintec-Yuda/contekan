import type { MDXContent } from "mdx/types";
import { readdir, readFile } from "node:fs/promises";
import path from "node:path";
import { readHeadings } from "./headings";
import { frameworks, type FrameworkSlug } from "./frameworks";

export const groups = ["Tes coding", "Dasar", "Database", "Fitur", "API", "Tampilan"] as const;

/** Ditulis di awal setiap file kartu: export const card = { ... } */
export type CardInfo = {
	title: string;
	summary: string;
	group: (typeof groups)[number];
	/** Istilah Indonesia dan Inggris, untuk pencarian nanti. */
	keywords: string[];
	/** Versi yang dipakai saat kodenya dites. */
	tested: string;
	docs: string;
};

export type Card = CardInfo & { framework: FrameworkSlug; topic: string; source: string; headings: { id: string; text: string }[]; Content: MDXContent };

const contentDir = path.join(process.cwd(), "src/content");

async function loadCard(framework: FrameworkSlug, topic: string): Promise<Card> {
	const file = await import(`@/content/${framework}/${topic}.mdx`);
	const info = file.card as CardInfo | undefined;
	if (!info || !groups.includes(info.group)) throw new Error(`${framework}/${topic}.mdx: "export const card" belum ada, atau group-nya tidak dikenal`);
	const source = await readFile(path.join(contentDir, framework, `${topic}.mdx`), "utf8");
	return { ...info, framework, topic, source, headings: readHeadings(source), Content: file.default };
}

/** Semua kartu satu framework, dibaca dari isi foldernya. Folder yang belum ada berarti belum ada kartu. */
export async function getCards(framework: FrameworkSlug): Promise<Card[]> {
	const files = await readdir(path.join(contentDir, framework)).catch((error: NodeJS.ErrnoException) => {
		if (error.code === "ENOENT") return [];
		throw error;
	});
	const topics = files.filter((file) => file.endsWith(".mdx")).map((file) => file.slice(0, -4));
	const cards = await Promise.all(topics.map((topic) => loadCard(framework, topic)));
	return cards.sort((a, b) => a.title.localeCompare(b.title, "id"));
}

export async function getFrameworksWithCards() {
	const all = await Promise.all(frameworks.map(async (framework) => ({ ...framework, cards: await getCards(framework.slug) })));
	return all.filter((framework) => framework.cards.length > 0);
}

export function groupCards(cards: Card[]) {
	return groups.map((group) => ({ group, items: cards.filter((card) => card.group === group) })).filter(({ items }) => items.length > 0);
}
