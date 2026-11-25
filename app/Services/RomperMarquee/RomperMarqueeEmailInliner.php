<?php

namespace App\Services\RomperMarquee;

use DOMDocument;
use DOMElement;

/**
 * Copies the Marquee stylesheet onto each element.
 * Gmail drops <style> blocks on this message and keeps style="" attributes.
 */
class RomperMarqueeEmailInliner
{
    public function inline(string $html): string
    {
        $css = '';
        if (preg_match_all('#<style\b[^>]*>(.*?)</style>#si', $html, $matches)) {
            $css = implode("\n", $matches[1]);
        }

        $rules = $this->parseRules($this->flattenCss($css));
        if ($rules === []) {
            return $html;
        }

        $mood = 'morning';
        if (preg_match('/\brm-shell\s+is-(morning|afternoon|evening)\b/', $html, $moodMatch)) {
            $mood = $moodMatch[1];
        }
        $variables = $this->variablesFor($rules, $mood);

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $nodes = $dom->getElementsByTagName('*');
        $list = [];
        foreach ($nodes as $node) {
            if ($node instanceof DOMElement) {
                $list[] = $node;
            }
        }

        foreach ($list as $node) {
            $this->apply($node, $rules, $variables);
        }

        $out = $dom->saveHTML() ?: $html;
        $out = preg_replace('/^<\?xml[^>]*>\s*/i', '', $out) ?? $out;

        return $out;
    }

    /**
     * @param array<int, array{selectors: array<int, string>, declarations: array<string, string>, order: int}> $rules
     * @return array<string, string>
     */
    private function variablesFor(array $rules, string $mood): array
    {
        $vars = [];
        $allowed = [
            '.rm-shell' => true,
            '.rm-shell.is-'.$mood => true,
        ];
        foreach ($rules as $rule) {
            foreach ($rule['selectors'] as $selector) {
                if (!isset($allowed[trim($selector)])) {
                    continue;
                }
                foreach ($rule['declarations'] as $property => $value) {
                    if (str_starts_with($property, '--')) {
                        $vars[$property] = $value;
                    }
                }
            }
        }

        return $vars;
    }

    /**
     * @param array<int, array{selectors: array<int, string>, declarations: array<string, string>, order: int}> $rules
     * @param array<string, string> $variables
     */
    private function apply(DOMElement $node, array $rules, array $variables): void
    {
        $winning = [];
        $inline = $this->declarations($node->getAttribute('style'));
        $rank = 0;
        foreach ($inline as $property => $value) {
            $winning[$property] = [1000, PHP_INT_MAX, $value];
        }

        foreach ($rules as $rule) {
            $rank++;
            foreach ($rule['selectors'] as $selector) {
                if (!$this->matches($node, $selector)) {
                    continue;
                }
                $specificity = $this->specificity($selector);
                foreach ($rule['declarations'] as $property => $value) {
                    if (str_starts_with($property, '--') || $property === 'content') {
                        continue;
                    }
                    $value = $this->resolveValue($value, $variables);
                    if ($value === '') {
                        continue;
                    }
                    $current = $winning[$property] ?? null;
                    if ($current === null || $specificity > $current[0] || ($specificity === $current[0] && $rank >= $current[1])) {
                        $winning[$property] = [$specificity, $rank, $value];
                    }
                }
            }
        }

        if ($node->hasAttribute('hidden')) {
            $winning['display'] = [10000, PHP_INT_MAX, 'none'];
        }

        if ($winning === []) {
            return;
        }

        $chunks = [];
        foreach ($winning as $property => $picked) {
            $chunks[] = $property.':'.$picked[2];
        }
        $node->setAttribute('style', implode(';', $chunks));
    }

    private function flattenCss(string $css): string
    {
        $css = preg_replace('#/\*.*?\*/#s', '', $css) ?? $css;
        $base = '';
        $media = '';
        $length = strlen($css);
        $i = 0;

        while ($i < $length) {
            if ($css[$i] === '@') {
                $start = $i;
                while ($i < $length && $css[$i] !== '{' && $css[$i] !== ';') {
                    $i++;
                }
                $prelude = substr($css, $start, $i - $start);
                if ($i < $length && $css[$i] === ';') {
                    $i++;
                    continue;
                }
                if ($i < $length && $css[$i] === '{') {
                    $i++;
                    $body = $this->readBalanced($css, $i);
                    if (stripos($prelude, '@media') === 0 && stripos($prelude, 'max-width') !== false) {
                        $media .= $body;
                    }
                    continue;
                }
                continue;
            }

            $base .= $css[$i];
            $i++;
        }

        return $base."\n".$media;
    }

    private function readBalanced(string $css, int &$i): string
    {
        $start = $i;
        $depth = 1;
        $length = strlen($css);
        while ($i < $length && $depth > 0) {
            if ($css[$i] === '{') {
                $depth++;
            } elseif ($css[$i] === '}') {
                $depth--;
            }
            $i++;
        }

        return substr($css, $start, max(0, $i - $start - 1));
    }

    /**
     * @return array<int, array{selectors: array<int, string>, declarations: array<string, string>, order: int}>
     */
    private function parseRules(string $css): array
    {
        $rules = [];
        $length = strlen($css);
        $i = 0;
        $order = 0;

        while ($i < $length) {
            while ($i < $length && ctype_space($css[$i])) {
                $i++;
            }
            if ($i >= $length) {
                break;
            }

            $selectorStart = $i;
            $depth = 0;
            while ($i < $length && !($css[$i] === '{' && $depth === 0)) {
                if ($css[$i] === '(') {
                    $depth++;
                } elseif ($css[$i] === ')' && $depth > 0) {
                    $depth--;
                }
                $i++;
            }
            if ($i >= $length || $css[$i] !== '{') {
                break;
            }

            $selector = trim(substr($css, $selectorStart, $i - $selectorStart));
            $i++;
            $body = $this->readBalanced($css, $i);
            if ($selector === '' || str_contains($selector, '@')) {
                continue;
            }

            $selectors = [];
            foreach ($this->splitList($selector) as $part) {
                $part = trim($part);
                if ($part === '' || preg_match('/[:\*\[#\+~]/', $part)) {
                    continue;
                }
                $selectors[] = preg_replace('/\s+/', ' ', $part) ?? $part;
            }
            if ($selectors === []) {
                continue;
            }

            $declarations = $this->declarations($body);
            if ($declarations === []) {
                continue;
            }

            $rules[] = [
                'selectors' => $selectors,
                'declarations' => $declarations,
                'order' => $order++,
            ];
        }

        return $rules;
    }

    /**
     * @return array<int, string>
     */
    private function splitList(string $value): array
    {
        $parts = [];
        $current = '';
        $depth = 0;
        $length = strlen($value);
        for ($i = 0; $i < $length; $i++) {
            $char = $value[$i];
            if ($char === '(') {
                $depth++;
            } elseif ($char === ')' && $depth > 0) {
                $depth--;
            }
            if ($char === ',' && $depth === 0) {
                $parts[] = $current;
                $current = '';
                continue;
            }
            $current .= $char;
        }
        if (trim($current) !== '') {
            $parts[] = $current;
        }

        return $parts;
    }

    /**
     * @return array<string, string>
     */
    private function declarations(string $body): array
    {
        $declarations = [];
        $current = '';
        $depth = 0;
        $length = strlen($body);
        $chunks = [];
        for ($i = 0; $i < $length; $i++) {
            $char = $body[$i];
            if ($char === '(') {
                $depth++;
            } elseif ($char === ')' && $depth > 0) {
                $depth--;
            }
            if ($char === ';' && $depth === 0) {
                $chunks[] = $current;
                $current = '';
                continue;
            }
            $current .= $char;
        }
        if (trim($current) !== '') {
            $chunks[] = $current;
        }

        foreach ($chunks as $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '' || !str_contains($chunk, ':')) {
                continue;
            }
            [$property, $value] = explode(':', $chunk, 2);
            $property = strtolower(trim($property));
            $value = trim($value);
            if ($property === '' || $value === '') {
                continue;
            }
            $declarations[$property] = $value;
        }

        return $declarations;
    }

    private function matches(DOMElement $node, string $selector): bool
    {
        $tokens = $this->tokenize($selector);
        if ($tokens === []) {
            return false;
        }

        $index = count($tokens) - 1;
        $current = $node;
        if (!$this->compoundMatches($current, $tokens[$index][1])) {
            return false;
        }

        for ($index = count($tokens) - 2; $index >= 0; $index--) {
            [$combinator, $compound] = $tokens[$index + 1];
            $left = $tokens[$index][1];
            if ($combinator === '>') {
                $parent = $current->parentNode;
                if (!$parent instanceof DOMElement || !$this->compoundMatches($parent, $left)) {
                    return false;
                }
                $current = $parent;
                continue;
            }

            $parent = $current->parentNode;
            $found = false;
            while ($parent instanceof DOMElement) {
                if ($this->compoundMatches($parent, $left)) {
                    $current = $parent;
                    $found = true;
                    break;
                }
                $parent = $parent->parentNode;
            }
            if (!$found) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    private function tokenize(string $selector): array
    {
        $parts = preg_split('/\s*(>)\s*|\s+/', trim($selector), -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        if ($parts === false) {
            return [];
        }

        $tokens = [];
        $combinator = ' ';
        foreach ($parts as $part) {
            if ($part === '>') {
                $combinator = '>';
                continue;
            }
            $tokens[] = [$combinator, $part];
            $combinator = ' ';
        }

        return $tokens;
    }

    private function compoundMatches(DOMElement $node, string $compound): bool
    {
        if (!preg_match('/^([a-z][a-z0-9]*)?((?:\.[_a-zA-Z0-9-]+)+)?$/i', $compound, $match)) {
            return false;
        }

        $tag = strtolower($match[1] ?? '');
        if ($tag !== '' && strtolower($node->tagName) !== $tag) {
            return false;
        }

        $classPart = $match[2] ?? '';
        if ($classPart === '') {
            return $tag !== '';
        }

        preg_match_all('/\.([_a-zA-Z0-9-]+)/', $classPart, $classes);
        $have = preg_split('/\s+/', trim($node->getAttribute('class'))) ?: [];
        foreach ($classes[1] as $class) {
            if (!in_array($class, $have, true)) {
                return false;
            }
        }

        return true;
    }

    private function specificity(string $selector): int
    {
        $classes = preg_match_all('/\.[_a-zA-Z0-9-]+/', $selector);
        $tags = preg_match_all('/(^|[\s>])[a-z][a-z0-9]*/i', $selector);

        return ($classes * 10) + $tags;
    }

    /**
     * @param array<string, string> $variables
     */
    private function resolveValue(string $value, array $variables, int $depth = 0): string
    {
        if ($depth > 6) {
            return $value;
        }

        $value = preg_replace_callback('/clamp\(\s*([^,]+),([^,]+),([^)]+)\)/i', function (array $match): string {
            return trim($match[2]);
        }, $value) ?? $value;

        $resolved = preg_replace_callback('/var\(\s*(--[a-z0-9_-]+)\s*(?:,\s*([^)]*))?\)/i', function (array $match) use ($variables, $depth): string {
            $name = $match[1];
            if (isset($variables[$name]) && $variables[$name] !== '') {
                return $this->resolveValue($variables[$name], $variables, $depth + 1);
            }

            return isset($match[2]) ? trim($match[2]) : '';
        }, $value) ?? $value;

        return trim($resolved);
    }
}
