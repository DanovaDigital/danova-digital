<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Converts the readable parts of a rendered page (<main> and <footer>) into compact Markdown,
 * so agents that send "Accept: text/markdown" get the same content without the HTML weight.
 */
final class HtmlToMarkdown
{
    private const SKIP = ['script', 'style', 'svg', 'noscript', 'form', 'button', 'input', 'select', 'textarea', 'template', 'iframe', 'picture', 'img'];
    private const BLOCK = ['p', 'div', 'section', 'article', 'header', 'footer', 'main', 'nav', 'aside', 'figure', 'figcaption', 'blockquote', 'dl', 'dt', 'dd', 'address', 'details', 'summary'];

    public static function convert(string $html, string $baseUrl): string
    {
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $self = new self(rtrim($baseUrl, '/'));
        $title = trim((string) $dom->getElementsByTagName('title')->item(0)?->textContent);

        $parts = [];
        $main = $dom->getElementById('content');
        if ($main) {
            $parts[] = $self->render($main);
        }
        foreach ($dom->getElementsByTagName('footer') as $footer) {
            $parts[] = $self->render($footer);
        }

        $body = implode("\n\n", array_filter($parts));
        $body = preg_replace(['/[ \t]+\n/', '/^[ \t]+/m'], ["\n", ''], $body);
        $body = preg_replace('/\n{3,}/', "\n\n", $body);

        $heading = $title !== '' && !str_starts_with(ltrim($body), '# ') ? "# {$title}\n\n" : '';

        return $heading . trim($body) . "\n";
    }

    private function __construct(private string $baseUrl) {}

    private function render(DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $out .= preg_replace('/\s+/u', ' ', $child->textContent);
            } elseif ($child instanceof DOMElement) {
                $out .= $this->element($child);
            }
        }

        return $out;
    }

    private function element(DOMElement $el): string
    {
        $tag = strtolower($el->tagName);
        if (in_array($tag, self::SKIP, true) || $el->hasAttribute('hidden') || $el->getAttribute('aria-hidden') === 'true') {
            return '';
        }
        if (preg_match('/\bsr-only\b|\bskip-link\b/', $el->getAttribute('class'))) {
            return '';
        }

        $inner = fn () => trim($this->render($el));

        if (preg_match('/^h([1-6])$/', $tag, $m)) {
            $text = $inner();
            return $text === '' ? '' : "\n\n" . str_repeat('#', (int) $m[1]) . ' ' . $text . "\n\n";
        }

        return match (true) {
            $tag === 'br' => "\n",
            $tag === 'hr' => "\n\n---\n\n",
            $tag === 'strong' || $tag === 'b' => ($t = $inner()) === '' ? '' : " **{$t}** ",
            $tag === 'em' || $tag === 'i' => ($t = $inner()) === '' ? '' : " *{$t}* ",
            $tag === 'a' => $this->link($el, $inner()),
            $tag === 'ul' || $tag === 'ol' => "\n\n" . $this->list($el, $tag === 'ol') . "\n\n",
            $tag === 'li' => $inner(),
            in_array($tag, self::BLOCK, true) => ($t = $inner()) === '' ? '' : "\n\n{$t}\n\n",
            default => $this->render($el),
        };
    }

    private function list(DOMElement $list, bool $ordered): string
    {
        $lines = [];
        $i = 1;
        foreach ($list->childNodes as $child) {
            if ($child instanceof DOMElement && strtolower($child->tagName) === 'li') {
                $text = trim(preg_replace('/\s*\n+\s*/', ' ', $this->render($child)));
                if ($text !== '') {
                    $lines[] = ($ordered ? $i++ . '. ' : '- ') . $text;
                }
            }
        }

        return implode("\n", $lines);
    }

    private function link(DOMElement $a, string $text): string
    {
        $href = trim($a->getAttribute('href'));
        // Anchors, tracking redirects and scripts carry no value for a reader of plain text.
        if ($text === '' || $href === '' || str_starts_with($href, '#') || str_starts_with($href, 'javascript:') || str_contains($href, '/out/')) {
            return $text === '' ? '' : " {$text} ";
        }
        if (str_starts_with($href, '/')) {
            $href = $this->baseUrl . $href;
        }

        return " [{$text}]({$href}) ";
    }
}
