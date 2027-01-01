"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useEffect, useRef, useState, type KeyboardEvent } from "react";
import { searchCards, type SearchItem } from "@/lib/search";

type Props = { frameworks: { slug: string; title: string }[] };

export function Search({ frameworks }: Props) {
	const router = useRouter();
	const dialog = useRef<HTMLDialogElement>(null);
	const input = useRef<HTMLInputElement>(null);
	const [items, setItems] = useState<SearchItem[] | null>(null);
	const [failed, setFailed] = useState(false);
	const [query, setQuery] = useState("");
	const [selected, setSelected] = useState(0);

	const results = searchCards(items ?? [], query);
	const hasQuery = query.trim() !== "";

	async function loadItems() {
		setFailed(false);
		try {
			const response = await fetch(`${process.env.NEXT_PUBLIC_BASE_PATH ?? ""}/search-index.json`);
			if (!response.ok) throw new Error(String(response.status));
			setItems(await response.json());
		} catch {
			setFailed(true);
		}
	}

	function open() {
		if (dialog.current?.open) return;
		dialog.current?.showModal();
		input.current?.select(); // kata sebelumnya langsung tertimpa saat mengetik
		if (!items) loadItems();
	}

	const close = () => dialog.current?.close();

	useEffect(() => {
		function onKeyDown(event: globalThis.KeyboardEvent) {
			if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
				event.preventDefault();
				open();
			}
		}
		window.addEventListener("keydown", onKeyDown);
		return () => window.removeEventListener("keydown", onKeyDown);
	});

	function onInputKeyDown(event: KeyboardEvent) {
		if (event.nativeEvent.isComposing || results.length === 0) return;
		if (event.key === "ArrowDown" || event.key === "ArrowUp") {
			event.preventDefault();
			const next = (selected + (event.key === "ArrowDown" ? 1 : -1) + results.length) % results.length;
			setSelected(next);
			document.getElementById(`search-result-${next}`)?.scrollIntoView({ block: "nearest" });
		}
		if (event.key === "Enter") {
			event.preventDefault();
			close();
			router.push(results[selected].href);
		}
	}

	return (
		<>
			<button
				type="button"
				onClick={open}
				className="flex min-h-10 w-full max-w-72 items-center justify-between gap-3 rounded-lg border border-line bg-code px-3 text-sm text-muted hover:border-accent"
			>
				Cari kartu
				<kbd className="hidden font-mono text-xs sm:inline">⌘K</kbd>
			</button>

			<dialog
				ref={dialog}
				aria-label="Cari kartu"
				onClick={(event) => event.target === dialog.current && close()}
				className="mx-auto mt-[10vh] max-h-[75vh] w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-xl border border-line bg-bg text-fg backdrop:bg-black/50"
			>
				<div className="flex max-h-[75vh] flex-col">
					<div className="flex items-center border-b border-line pr-2">
						<input
							ref={input}
							type="text"
							role="combobox"
							aria-label="Cari kartu"
							aria-expanded={results.length > 0}
							aria-controls="search-results"
							aria-activedescendant={results.length > 0 ? `search-result-${selected}` : undefined}
							autoComplete="off"
							spellCheck={false}
							placeholder="Contoh: pdf, relasi, sync"
							value={query}
							onChange={(event) => {
								setQuery(event.target.value);
								setSelected(0);
							}}
							onKeyDown={onInputKeyDown}
							className="min-h-13 min-w-0 flex-1 bg-transparent px-4 text-base outline-none placeholder:text-muted"
						/>
						<button type="button" onClick={close} className="min-h-10 rounded-md px-3 text-sm text-muted hover:text-fg">
							Tutup
						</button>
					</div>

					<div className="overflow-y-auto p-2">
						<ul id="search-results" role="listbox" aria-label="Hasil">
							{results.map((item, index) => (
								<li key={item.href} id={`search-result-${index}`} role="option" aria-selected={index === selected}>
									<Link
										href={item.href}
										tabIndex={-1}
										onClick={close}
										onMouseMove={() => setSelected(index)}
										className={`block rounded-lg px-3 py-2 ${index === selected ? "bg-accent-soft" : ""}`}
									>
										<span className="flex items-baseline justify-between gap-3">
											<span className="font-medium">{item.title}</span>
											<span className="shrink-0 text-xs text-muted">{item.framework}</span>
										</span>
										<span className="block truncate text-sm text-muted">{item.summary}</span>
									</Link>
								</li>
							))}
						</ul>

						<div role="status" className="text-sm text-muted">
							{failed && (
								<p className="px-3 py-2">
									Daftar kartu gagal dimuat.{" "}
									<button type="button" onClick={loadItems} className="text-accent underline underline-offset-4">
										Coba lagi
									</button>
								</p>
							)}
							{!failed && !items && hasQuery && <p className="px-3 py-2">Memuat daftar kartu…</p>}
							{items && hasQuery && results.length === 0 && <p className="px-3 py-2">Tidak ada kartu untuk “{query.trim()}”.</p>}
						</div>

						{results.length === 0 && (
							<ul aria-label="Framework">
								{frameworks.map(({ slug, title }) => (
									<li key={slug}>
										<Link href={`/${slug}`} onClick={close} className="block rounded-lg px-3 py-2 hover:bg-accent-soft">
											Semua kartu {title}
										</Link>
									</li>
								))}
							</ul>
						)}
					</div>
				</div>
			</dialog>
		</>
	);
}
