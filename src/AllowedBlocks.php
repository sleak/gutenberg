<?php

namespace Sleak\Gutenberg;

class AllowedBlocks
{
    /**
     * @param  bool|array<int, string>  $allowedBlockTypes
     * @return bool|array<int, string>
     */
    public function filter(bool|array $allowedBlockTypes, mixed $blockEditorContext = null): bool|array
    {
        $allowed = config('gutenberg.allowed');

        if ($allowed === null) {
            return $allowedBlockTypes;
        }

        if (! is_array($allowed)) {
            return $allowedBlockTypes;
        }

        $filtered = apply_filters('sleak/gutenberg/allowed', $allowed, $blockEditorContext);

        return is_array($filtered) ? $filtered : $allowed;
    }
}
