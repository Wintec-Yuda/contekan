"use client";

/** Didengar oleh Search, yang hanya ada satu di header. */
export const openSearchEvent = "open-search";

export function SearchTrigger({ large = false }: { large?: boolean }) {
	return (
		<button
			type="button"
			onClick={() => window.dispatchEvent(new Event(openSearchEvent))}
			className={`flex w-full items-center gap-3 rounded-lg border border-line bg-code text-left text-muted hover:border-accent ${large ? "min-h-14 max-w-xl px-4 text-base" : "min-h-10 max-w-72 px-3 text-sm"}`}
		>
			<svg aria-hidden viewBox="0 0 24 24" className="size-4 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round">
				<path d="M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM15.5 15.5 20 20" />
			</svg>
			<span className="min-w-0 flex-1 truncate">{large ? "Cari: pdf, relasi, upload, login…" : "Cari kartu"}</span>
			<kbd className="hidden font-mono text-xs sm:inline">⌘K</kbd>
		</button>
	);
}
