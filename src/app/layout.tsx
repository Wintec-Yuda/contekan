import type { Metadata } from "next";
import { Geist, Geist_Mono } from "next/font/google";
import Link from "next/link";
import { Search } from "@/components/search";
import { SearchTrigger } from "@/components/search-trigger";
import { ThemeToggle } from "@/components/theme-toggle";
import { getFrameworksWithCards } from "@/lib/cards";
import { themeScript } from "@/lib/theme-script";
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
		// Temanya dipasang themeScript sebelum React jalan, jadi atribut html boleh berbeda.
		<html lang="id" className={`${geistSans.variable} ${geistMono.variable} antialiased`} suppressHydrationWarning>
			<body className="min-h-dvh font-sans">
				<script dangerouslySetInnerHTML={{ __html: themeScript }} />
				<header className="sticky top-0 z-10 border-b border-line bg-bg">
					<div className="mx-auto flex h-14 max-w-7xl items-center gap-3 px-4 sm:px-6">
						<Link href="/" className="mr-auto text-lg font-semibold tracking-tight">
							Contekan
						</Link>
						<SearchTrigger />
						<ThemeToggle />
					</div>
				</header>
				<main className="mx-auto max-w-7xl px-4 sm:px-6">{children}</main>
				<Search frameworks={frameworks} />
			</body>
		</html>
	);
}
