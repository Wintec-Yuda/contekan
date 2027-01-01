/** Meneruskan nama file di pembuka blok kode (```php title="app/Models/Product.php") ke komponen CodeBlock. */
export default function codeMeta() {
	return (tree) => {
		const visit = (node) => {
			if (node.type === "code") {
				const title = /title="([^"]+)"/.exec(node.meta ?? "")?.[1];
				if (title) node.data = { ...node.data, hProperties: { ...node.data?.hProperties, title } };
			}
			node.children?.forEach(visit);
		};
		visit(tree);
	};
}
