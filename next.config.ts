import createMDX from "@next/mdx";
import type { NextConfig } from "next";
import path from "node:path";

// Di GitHub Pages alamatnya /contekan, di laptop kosong. Diisi oleh .github/workflows/pages.yml.
const basePath = process.env.NEXT_PUBLIC_BASE_PATH ?? "";

const nextConfig: NextConfig = {
	output: "export",
	basePath,
	trailingSlash: true, // jadi /laravel/index.html, supaya tidak bentrok dengan folder /laravel
	turbopack: {
		rules: { "*.css": { loaders: ["@tailwindcss/turbopack"], as: "*.css" } },
	},
};

const withMDX = createMDX({
	// Plugin harus berupa string (syarat Turbopack), jadi plugin sendiri ditulis dengan alamat lengkapnya.
	options: { remarkPlugins: ["remark-gfm", path.join(process.cwd(), "src/mdx/code-meta.mjs")] },
});

export default withMDX(nextConfig);
