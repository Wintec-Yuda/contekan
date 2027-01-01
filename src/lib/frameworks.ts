/** Urutan di sini adalah urutan tampilnya. Framework baru muncul setelah punya kartu di src/content/<slug>. */
export const frameworks = [
	{ slug: "laravel", title: "Laravel" },
	{ slug: "nestjs", title: "NestJS" },
	{ slug: "go", title: "Go" },
	{ slug: "react", title: "React" },
	{ slug: "nextjs", title: "Next.js" },
	{ slug: "vue", title: "Vue" },
	{ slug: "react-native", title: "React Native" },
] as const;

export type FrameworkSlug = (typeof frameworks)[number]["slug"];
