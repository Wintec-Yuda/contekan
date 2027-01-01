"use client";

import { useEffect, useState } from "react";

const labels = { idle: "Salin", copied: "Tersalin", failed: "Gagal, salin manual" };

export function CopyButton({ text }: { text: string }) {
	const [status, setStatus] = useState<keyof typeof labels>("idle");

	useEffect(() => {
		if (status === "idle") return;
		const timer = setTimeout(() => setStatus("idle"), 2000);
		return () => clearTimeout(timer);
	}, [status]);

	async function copy() {
		try {
			await navigator.clipboard.writeText(text);
			setStatus("copied");
		} catch {
			setStatus("failed");
		}
	}

	return (
		<button type="button" onClick={copy} className="min-h-9 shrink-0 rounded-md px-3 text-sm font-medium text-accent hover:bg-accent-soft">
			<span aria-live="polite">{labels[status]}</span>
		</button>
	);
}
