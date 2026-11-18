<?php

namespace Sleak\Gutenberg;

class BlockRegistry
{
    public function register(): void
    {
        $blocksDir = config('gutenberg.blocks_path');

        if (! is_string($blocksDir) || ! is_dir($blocksDir) || ! function_exists('register_block_type')) {
            return;
        }

        foreach (scandir($blocksDir) ?: [] as $folder) {
            if ($folder === '.' || $folder === '..') {
                continue;
            }

            $blockJson = $blocksDir.'/'.$folder.'/block.json';

            if (is_file($blockJson)) {
                register_block_type($blockJson);
            }
        }
    }
}
