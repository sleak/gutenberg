# Dual driver

The published page runs Alpine from the PHP schema. The Gutenberg canvas keeps interactive state in block attributes and context, driven from `editor.jsx`.

1. Persist editor-visible state in block attributes or parent context.
2. Drive visibility and ARIA from those values in `editor.jsx`.
3. Wire controls with React `onClick`. Do not call Alpine from the editor.
4. Leave the Alpine bindings in the PHP schema for the published frontend.

`sleak/gutenberg` does not ship Alpine.
