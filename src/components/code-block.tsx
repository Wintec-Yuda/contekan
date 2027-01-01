import type { ComponentProps, ReactElement } from "react";
import { codeToHtml } from "shiki";
import { CopyButton } from "./copy-button";

type CodeElement = ReactElement<{ className?: string; title?: string; children?: string }>;

export async function CodeBlock({ children }: ComponentProps<"pre">) {
	const { className, title, children: source = "" } = (children as CodeElement).props;
	const code = source.trimEnd();
	const lang = className?.replace("language-", "") ?? "text";
	// Warna dua tema sekaligus, dipilih lewat CSS di globals.css.
	const html = await codeToHtml(code, { lang, themes: { light: "github-light-high-contrast", dark: "github-dark-high-contrast" }, defaultColor: false });

	return (
		<figure className="code-block overflow-hidden rounded-lg border border-line bg-code">
			<figcaption className="flex items-center justify-between gap-3 border-b border-line py-1 pr-1 pl-4">
				<span className="min-w-0 truncate font-mono text-xs text-muted">{title ?? (lang === "bash" ? "Terminal" : lang)}</span>
				<CopyButton text={code} />
			</figcaption>
			<div dangerouslySetInnerHTML={{ __html: html }} />
		</figure>
	);
}
