import type { MDXComponents } from "mdx/types";
import Link from "next/link";
import { CodeBlock } from "@/components/code-block";

const components: MDXComponents = {
	pre: CodeBlock,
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
