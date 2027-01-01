import assert from "node:assert/strict";
import { test } from "node:test";
import { searchCards, type SearchItem } from "./search.ts";

const item = (title: string, keywords: string, body = "", framework = "Laravel"): SearchItem => ({ href: `/${title}`, framework, title, summary: "", keywords, body });
const items = [
	item("Login dan role", "masuk, hak akses", "download sync"),
	item("Export PDF", "unduh, download, cetak"),
	item("Export PDF", "unduh, download, cetak", "", "NestJS"),
	item("Many to Many", "pivot", "$product->tags()->syncWithoutDetaching([2, 3])"),
];
const titles = (query: string) => searchCards(items, query).map(({ framework, title }) => `${framework}: ${title}`);

test("kata kunci Indonesia ketemu, dan menang dari isi kartu", () => {
	assert.deepEqual(titles("download"), ["Laravel: Export PDF", "NestJS: Export PDF", "Laravel: Login dan role"]);
	assert.equal(titles("unduh").length, 2);
});

test("semua kata harus cocok, termasuk nama framework", () => {
	assert.deepEqual(titles("nestjs pdf"), ["NestJS: Export PDF"]);
	assert.deepEqual(titles("pdf pivot"), []);
});

test("huruf besar, tanda hubung, dan kurung tidak berpengaruh", () => {
	assert.deepEqual(titles("MANY-TO-MANY"), ["Laravel: Many to Many"]);
	assert.deepEqual(titles("syncWithoutDetaching()"), ["Laravel: Many to Many"]);
});

test("kata utuh di atas potongan kata", () => {
	const cards = [item("Kirim email", "attachment"), item("Many to Many", "attach, sync")];
	assert.deepEqual(
		searchCards(cards, "attach").map(({ title }) => title),
		["Many to Many", "Kirim email"],
	);
});

test("kosong tidak menghasilkan apa-apa", () => {
	assert.deepEqual(titles("  "), []);
	assert.deepEqual(titles("()"), []);
});
