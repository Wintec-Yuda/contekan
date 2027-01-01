import type { MDXComponents } from "mdx/types";
import Link from "next/link";
import { CodeBlock } from "@/components/code-block";
import { Explain } from "@/components/explain";
import { headingId } from "@/lib/headings";

const components: MDXComponents = {
	pre: CodeBlock,
	Explain,
	h2: ({ children }) => <h2 id={headingId(String(children))}>{children}</h2>,
	a: ({ href = "", children }) => <Link href={href}>{children}</Link>,
	table: ({ children }) => (
		<div className="overflow-x-auto">
			<table>{children}</table>
		</div>
	),
};

export function useMDXComponents(): MDXComponents {
	return components;
}
