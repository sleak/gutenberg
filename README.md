# sleak/gutenberg

Block registration, the editor host, and `make:block` for Sleak. The theme keeps its blocks, filters, and `EditorConfig`.

```bash
composer require sleak/gutenberg
```

```js
import gutenberg from './vendor/sleak/gutenberg/vite.js';

export default defineConfig({
    plugins: [gutenberg()],
});
```

```js
import 'virtual:sleak/gutenberg';
```

`config/gutenberg.php` sets the block path, the filter path, the category, and the allowlist. `null` for `allowed` leaves WordPress's list untouched. The filter is `sleak/gutenberg/allowed`.

The editor host injects `window.sleak` on `block_editor_settings_all` at priority 30, after Parity's `window.parity` injection at priority 20. The payload is whatever `sleak/editor/config` returns.

```bash
wp acorn make:block notice --template=basic
```

Templates are `basic`, `innerblocks`, and `dynamic`.

See [dual-driver.md](docs/dual-driver.md).
