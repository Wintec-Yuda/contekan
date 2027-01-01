"use client";

import { useSyncExternalStore } from "react";

type Theme = "dark" | "light";

const readTheme = (): Theme => (document.documentElement.dataset.theme === "light" ? "light" : "dark");

function subscribe(onChange: () => void) {
	const observer = new MutationObserver(onChange);
	observer.observe(document.documentElement, { attributeFilter: ["data-theme"] });
	return () => observer.disconnect();
}

export function ThemeToggle() {
	const theme = useSyncExternalStore(subscribe, readTheme, () => "dark");
	const next: Theme = theme === "dark" ? "light" : "dark";
	const label = next === "light" ? "Terang" : "Gelap";

	function change() {
		document.documentElement.dataset.theme = next;
		try {
			localStorage.setItem("theme", next);
		} catch {
			// penyimpanan diblokir: temanya tetap berganti, hanya tidak diingat
		}
	}

	return (
		<button
			type="button"
			onClick={change}
			aria-label={`Ganti ke tema ${label.toLowerCase()}`}
			className="flex min-h-10 shrink-0 items-center gap-2 rounded-lg border border-line px-3 text-sm text-muted hover:border-accent hover:text-fg"
		>
			<svg aria-hidden viewBox="0 0 24 24" className="size-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
				{next === "light" ? (
					<path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8ZM12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
				) : (
					<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z" />
				)}
			</svg>
			<span className="hidden sm:inline">{label}</span>
		</button>
	);
}
