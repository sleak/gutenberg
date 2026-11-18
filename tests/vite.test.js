import { describe, expect, it } from 'vitest';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { collectFiles, virtualSource } from '../vite.js';

describe('virtual:sleak/gutenberg', () => {
    it('imports block indexes and filter jsx files', () => {
        const root = fs.mkdtempSync(path.join(os.tmpdir(), 'sleak-gutenberg-'));
        const block = path.join(root, 'blocks', 'card');
        const filters = path.join(root, 'filters');
        fs.mkdirSync(block, { recursive: true });
        fs.mkdirSync(filters, { recursive: true });
        fs.writeFileSync(path.join(block, 'index.js'), '');
        fs.writeFileSync(path.join(block, 'editor.jsx'), '');
        fs.writeFileSync(path.join(filters, 'tabs.jsx'), '');

        const files = [
            ...collectFiles(path.join(root, 'blocks'), /\/index\.js$/),
            ...collectFiles(path.join(root, 'filters'), /\.jsx$/),
        ];
        const source = virtualSource(files);

        expect(source).toContain(path.join(block, 'index.js'));
        expect(source).toContain(path.join(filters, 'tabs.jsx'));
        expect(source).not.toContain('editor.jsx');
    });
});
