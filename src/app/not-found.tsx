import Link from "next/link";

export default function NotFound() {
	return (
		<div className="py-10">
			<h1 className="text-3xl font-semibold tracking-tight">Kartu ini belum ada</h1>
			<p className="mt-2 text-muted">
				Lihat yang sudah ada di{" "}
				<Link href="/" className="text-accent underline underline-offset-4">
					beranda
				</Link>
				.
			</p>
		</div>
	);
}
