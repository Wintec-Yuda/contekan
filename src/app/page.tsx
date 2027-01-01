import { CardList } from "@/components/card-list";
import { SearchTrigger } from "@/components/search-trigger";
import { getFrameworksWithCards } from "@/lib/cards";

export default async function HomePage() {
	const available = await getFrameworksWithCards();

	return (
		<div className="py-10 sm:py-14">
			<h1 className="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">Cari kodenya, salin, tempel</h1>
			<p className="mt-3 max-w-xl text-muted">Judul di setiap kotak kode adalah file tempat menempelnya. Tinggal ganti nama model dan kolomnya.</p>
			<div className="mt-6">
				<SearchTrigger large />
			</div>
			{available.map(({ slug, title, cards }) => (
				<section key={slug} className="mt-12">
					<h2 className="text-2xl font-semibold tracking-tight">{title}</h2>
					<CardList cards={cards} />
				</section>
			))}
		</div>
	);
}
