import type { ReactNode } from "react";

type Props = { title?: string; children: ReactNode };

/** Penjelasan yang bisa dibuka, ditulis tepat di bawah blok kode yang dijelaskan. */
export function Explain({ title = "Penjelasan", children }: Props) {
	return (
		<details className="explain group rounded-lg border border-line">
			<summary className="flex cursor-pointer list-none items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-accent hover:bg-accent-soft [&::-webkit-details-marker]:hidden">
				<svg aria-hidden viewBox="0 0 24 24" className="size-4 shrink-0 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
					<path d="m9 6 6 6-6 6" />
				</svg>
				{title}
			</summary>
			<div className="explain-body border-t border-line px-4 py-3">{children}</div>
		</details>
	);
}
