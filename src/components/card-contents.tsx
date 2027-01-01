/** Daftar isi kartu: di kanan saat layar lebar, di bawah judul saat sempit. */
export function CardContents({ headings }: { headings: { id: string; text: string }[] }) {
	return (
		<nav aria-label="Isi kartu" className="mt-5 xl:col-start-2 xl:row-span-3 xl:row-start-1 xl:mt-0">
			<div className="xl:sticky xl:top-24">
				<p className="hidden text-sm font-semibold xl:block">Isi kartu</p>
				<ul className="flex flex-wrap gap-2 xl:mt-2 xl:block">
					{headings.map(({ id, text }) => (
						<li key={id}>
							<a href={`#${id}`} className="flex min-h-9 items-center rounded-lg border border-line px-3 text-sm text-muted hover:text-accent xl:min-h-0 xl:border-0 xl:px-0 xl:py-1">
								{text}
							</a>
						</li>
					))}
				</ul>
			</div>
		</nav>
	);
}
