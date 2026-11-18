/**
 * First-party Vite plugin for Sleak blocks.
 *
 *   import gutenberg from './vendor/sleak/gutenberg/vite.js';
 *   export default defineConfig({ plugins: [gutenberg()] });
 *
 * editor.js then loads the blocks and filters:
 *
 *   import 'virtual:sleak/gutenberg';
 */

import fs from 'node:fs';
import path from 'node:path';

export const VIRTUAL_ID = 'virtual:sleak/gutenberg';

/**
 * @param {string} directory
 * @param {RegExp} pattern
 * @returns {string[]}
 */
export function collectFiles(directory, pattern) {
    if (!fs.existsSync(directory)) {
        return [];
    }

    const files = [];

    const walk = (current) => {
        for (const entry of fs.readdirSync(current, { withFileTypes: true })) {
            const full = path.join(current, entry.name);

            if (entry.isDirectory()) {
                walk(full);
                continue;
            }

            if (pattern.test(full.split(path.sep).join('/'))) {
                files.push(full);
            }
        }
    };

    walk(directory);

    return files.sort();
}

/**
 * @param {string[]} files
 * @returns {string}
 */
export function virtualSource(files) {
    return files.map((file) => `import ${JSON.stringify(file)};`).join('\n') + '\n';
}

/**
 * @param {{ blocksDir?: string, filtersDir?: string }} [options]
 * @returns {import('vite').Plugin}
 */
export default function gutenberg(options = {}) {
    const {
        blocksDir = 'resources/js/gutenberg/blocks',
        filtersDir = 'resources/js/gutenberg/filters',
    } = options;

    let root = process.cwd();

    const files = () => {
        const blocks = collectFiles(path.resolve(root, blocksDir), /\/index\.js$/);
        const filters = collectFiles(path.resolve(root, filtersDir), /\.jsx$/);

        return [...blocks, ...filters];
    };

    return {
        name: 'sleak-gutenberg',
        enforce: 'pre',
        configResolved(config) {
            root = config.root;
        },
        resolveId(id) {
            if (id === VIRTUAL_ID) {
                return `\0${VIRTUAL_ID}`;
            }

            return null;
        },
        load(id) {
            if (id !== `\0${VIRTUAL_ID}`) {
                return null;
            }

            return virtualSource(files());
        },
    };
}
