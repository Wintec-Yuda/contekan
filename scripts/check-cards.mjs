// Memastikan kode di kartu sama dengan kode yang benar-benar jalan di examples/<framework>.
// Blok kode dengan title="..." atau from="..." dicocokkan baris per baris, berurutan. Baris kosong dan komentar diabaikan.
import { readdir, readFile } from "node:fs/promises";
import path from "node:path";

const contentDir = "src/content";
const problems = [];
let blocks = 0;

const normalize = (line) => line.replace(/\s*\/\/ .*$/, "").replace("->create();", "").trim(); // ->create() penutup bootstrap/app.php tidak ikut ditempel

for (const file of await readdir(contentDir, { recursive: true })) {
	if (!file.endsWith(".mdx")) continue;
	const framework = file.split(path.sep)[0];
	const source = await readFile(path.join(contentDir, file), "utf8");

	for (const [, lang, meta, code] of source.matchAll(/^```(\w+)([^\n]*)\n([\s\S]*?)^```$/gm)) {
		if (lang === "bash" || lang === "ini") continue; // perintah dan .env tidak punya padanan file
		if (meta.includes('version="')) continue; // khusus versi lama, dites di project terpisah
		const target = /(?:from|title)="([^"]+)"/.exec(meta.replace(/title="[^"]*"(?=.*from=)/, ""))?.[1];
		if (!target) {
			problems.push(`${file}: blok ${lang} tanpa title atau from, jadi tidak bisa dicek`);
			continue;
		}
		blocks++;
		const example = await readFile(path.join("examples", framework, target), "utf8").catch(() => null);
		if (example === null) {
			problems.push(`${file}: examples/${framework}/${target} tidak ada`);
			continue;
		}
		const lines = example.split("\n").map(normalize);
		let position = 0;
		for (const line of code.split("\n").map(normalize).filter(Boolean)) {
			const found = lines.indexOf(line, position);
			if (found === -1) {
				problems.push(`${file}: tidak ada di ${target} (atau urutannya beda): ${line}`);
				break;
			}
			position = found + 1;
		}
	}
}

if (problems.length) {
	console.error(problems.join("\n"));
	process.exit(1);
}
console.log(`${blocks} blok kode cocok dengan project contoh.`);
