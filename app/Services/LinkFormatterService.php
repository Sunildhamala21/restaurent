<?php

namespace App\Services;

use App\Models\Blog;
use DOMDocument;

class LinkFormatterService
{
    public function extractLinks(string $content): array
    {
        $internalLinks = [];
        $externalLinks = [];
        $referenceIds = [];
        $references = [];

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));

        $anchors = $dom->getElementsByTagName('a');

        foreach ($anchors as $anchor) {
            $href = $anchor->getAttribute('href');
            $label = trim($anchor->nodeValue);

            if (str_contains($href, url('/blogs'))) {
                $slug = basename($href);
                $blog = Blog::where('slug', $slug)->first();
                if ($blog) {
                    $internalLinks[] = [
                        'id' => $blog->id,
                        'title' => $blog->title,
                        'url' => route('front.blogs.show', ['slug' => $blog->slug]),
                    ];
                }
            } elseif (str_starts_with($href, 'http')) {
                $externalLinks[] = [
                    'url' => $href,
                    'label' => $label ?: $href,
                ];
            } elseif (preg_match('/^ref:(\d+)$/', $href, $match)) {
                $referenceIds[] = $match[1];
            }
        }

        preg_match_all('/\{\{ref:(\d+)\}\}/', $content, $refMatches);
        if (!empty($refMatches[1])) {
            $referenceIds = array_merge($referenceIds, $refMatches[1]);
        }

        $refNodes = $dom->getElementsByTagName('ref');
        foreach ($refNodes as $node) {
            $id = $node->getAttribute('id');
            $text = trim($node->textContent);
            if ($id && $text) {
                $references[$id] = $text;
            }
        }

        $references = array_map(function($id) use ($references) {
            return ['id' => $id, 'text' => $references[$id]];
        }, array_keys($references));
    
        return [
            'internal' => $internalLinks,
            'external' => $externalLinks,
            'references' => $references,
        ];
    }
}
