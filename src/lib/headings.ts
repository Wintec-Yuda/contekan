export const headingId = (text: string) =>
	text
		.toLowerCase()
		.replace(/[^a-z0-9]+/g, "-")
		.replace(/^-|-$/g, "");

/** Judul bagian (##) di luar blok kode, untuk daftar isi kartu. */
export function readHeadings(source: string) {
	return [...source.replace(/^```[\s\S]*?^```$/gm, "").matchAll(/^## (.+)$/gm)].map(([, text]) => ({ id: headingId(text), text }));
}
