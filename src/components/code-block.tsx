import type { ComponentProps, ReactElement } from "react";
import { codeToHtml } from "shiki";
import { CopyButton } from "./copy-button";

type CodeElement = ReactElement<{ className?: string; title?: string; children?: string }>;

const icons = {
	terminal: "m5 7 5 5-5 5M13 17h6",
	file: "M14 3H6v18h12V7l-4-4ZM14 3v4h4",
	example: "m9 7-5 5 5 5M15 7l5 5-5 5",
};

export async function CodeBlock({ children }: ComponentProps<"pre">) {
	const { className, title, children: source = "" } = (children as CodeElement).props;
	const code = source.trimEnd();
	const lang = className?.replace("language-", "") ?? "text";
	const kind = lang === "bash" ? "terminal" : /\/|^\.env|^[\w.]+\.(json|ts)\b/.test(title ?? "") ? "file" : "example";
	// Warna dua tema sekaligus, dipilih lewat CSS di globals.css.
	const html = await codeToHtml(code, { lang, themes: { light: "github-light-high-contrast", dark: "github-dark-high-contrast" }, defaultColor: false });

	return (
		<figure className="code-block overflow-hidden rounded-lg border border-line bg-code">
			<figcaption className="flex items-center justify-between gap-3 border-b border-line py-1 pr-1 pl-4">
				<span className="flex min-w-0 items-center gap-2 text-sm">
					<svg aria-hidden viewBox="0 0 24 24" className="size-4 shrink-0 text-accent" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
						<path d={icons[kind]} />
					</svg>
					<span className={`min-w-0 [overflow-wrap:anywhere] ${kind === "file" ? "font-mono text-xs" : "font-medium"}`}>{title ?? "Jalankan di terminal"}</span>
				</span>
				<CopyButton text={code} />
			</figcaption>
			<div dangerouslySetInnerHTML={{ __html: html }} />
		</figure>
	);
}
