<?php

namespace Sleak\Gutenberg;

class BlockCategory
{
    /**
     * @param  array<int, array<string, mixed>>  $categories
     * @return array<int, array<string, mixed>>
     */
    public function register(array $categories): array
    {
        $slug = (string) config('gutenberg.category.slug', 'sleak');
        $title = (string) config('gutenberg.category.title', 'sleak');
        $domain = (string) config('gutenberg.text_domain', 'sleak');

        $categories[] = [
            'slug' => $slug,
            'title' => function_exists('translate') ? translate($title, $domain) : $title,
        ];

        return $categories;
    }
}
