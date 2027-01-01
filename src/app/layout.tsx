import type { Metadata } from "next";
import { Geist, Geist_Mono } from "next/font/google";
import Link from "next/link";
import { Search } from "@/components/search";
import { getFrameworksWithCards } from "@/lib/cards";
import "./globals.css";

const geistSans = Geist({ variable: "--font-geist-sans", subsets: ["latin"] });
const geistMono = Geist_Mono({ variable: "--font-geist-mono", subsets: ["latin"] });

export const metadata: Metadata = {
	title: { default: "Contekan", template: "%s · Contekan" },
	description: "Cheatsheet kode per framework: salin, tempel, ganti nama modelnya.",
};

export default async function RootLayout({ children }: LayoutProps<"/">) {
	const frameworks = (await getFrameworksWithCards()).map(({ slug, title }) => ({ slug, title }));

	return (
		<html lang="id" className={`${geistSans.variable} ${geistMono.variable} antialiased`}>
			<body className="min-h-dvh font-sans">
				<header className="border-b border-line">
					<div className="mx-auto flex h-14 max-w-4xl items-center justify-between gap-6 px-4 sm:px-6">
						<Link href="/" className="text-lg font-semibold tracking-tight">
							Contekan
						</Link>
						<Search frameworks={frameworks} />
					</div>
				</header>
				<main className="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-12">{children}</main>
			</body>
		</html>
	);
}
