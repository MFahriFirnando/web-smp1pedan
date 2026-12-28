<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Sanitize rich-text HTML using an allowlist of permitted tags and
 * attributes (PRD §12.4) to mitigate stored XSS. Content editors get
 * safe formatting without arbitrary HTML/CSS/JS injection (PRD §8.5).
 */
class HtmlSanitizer
{
    /**
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li',
        'h2', 'h3', 'h4',
        'blockquote', 'pre', 'code',
        'a', 'img', 'figure', 'figcaption', 'hr',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'span',
    ];

    /**
     * @var array<string, array<int, string>> tag => allowed attributes
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'span' => ['class'],
        'th' => ['colspan', 'scope'],
        'td' => ['colspan'],
    ];

    public function sanitize(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');

        libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"?><body>'.$html.'</body>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );
        libxml_clear_errors();

        $this->sanitizeNode($document->documentElement);

        $body = $document->getElementsByTagName('body')->item(0);

        $output = '';

        if ($body !== null) {
            foreach ($body->childNodes as $child) {
                $output .= $document->saveHTML($child);
            }
        }

        return str_replace('src="images/', 'src="/images/', trim($output));
    }

    private function sanitizeNode(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \DOMText) {
                continue; // Text nodes are safe.
            }

            if (! $child instanceof DOMElement) {
                // Remove comments, processing instructions, CDATA, etc.
                $node->removeChild($child);

                continue;
            }

            $tag = strtolower($child->tagName);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unwrap the unknown element, keeping its children, then
                // sanitize what moved up.
                $parent = $child->parentNode;

                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }

                $parent->removeChild($child);

                $this->sanitizeNode($parent);

                continue;
            }

            $this->sanitizeAttributes($child);
            $this->sanitizeNode($child);
        }
    }

    private function sanitizeAttributes(DOMElement $element): void
    {
        $allowed = self::ALLOWED_ATTRIBUTES[$element->tagName] ?? [];

        foreach (iterator_to_array($element->attributes) as $attribute) {
            /** @var \DOMAttr $attribute */
            $name = strtolower($attribute->name);

            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($attribute->name);

                continue;
            }

            // URL attributes must not use dangerous schemes.
            if (in_array($name, ['href', 'src'], true)
                && preg_match('#^\s*(javascript|data|vbscript):#i', $attribute->value)
            ) {
                $element->removeAttribute($attribute->name);
            }
        }

        if ($element->tagName === 'a' && $element->hasAttribute('href')) {
            $element->setAttribute('rel', 'noopener');
        }
    }
}
