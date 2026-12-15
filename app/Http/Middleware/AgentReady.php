<?php

namespace App\Http\Middleware;

use App\Support\HtmlToMarkdown;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Makes public pages friendlier to AI agents:
 *  - serves Markdown when the client asks for text/markdown instead of text/html;
 *  - advertises llms.txt, the sitemap and the MCP server card through RFC 8288 Link headers on the homepage.
 */
class AgentReady
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!in_array($request->method(), ['GET', 'HEAD'], true) || $request->is('admin', 'admin/*')) {
            return $response;
        }

        $isHtml = str_contains((string) $response->headers->get('Content-Type'), 'text/html');
        if (!$isHtml || $response->getStatusCode() !== 200) {
            return $response;
        }

        // Same URL, different representation: caches must key on Accept.
        $response->headers->set('Vary', 'Accept', false);

        if ($request->routeIs('landing')) {
            $response->headers->set('Link', implode(', ', [
                '</llms.txt>; rel="describedby"; type="text/plain"',
                '</sitemap.xml>; rel="sitemap"; type="application/xml"',
                '</.well-known/mcp/server-card.json>; rel="mcp-server-card"; type="application/json"',
            ]), false);
        }

        if ($request->prefers(['text/html', 'text/markdown']) === 'text/markdown') {
            $markdown = HtmlToMarkdown::convert((string) $response->getContent(), rtrim(config('app.url'), '/'));
            $response->setContent($markdown);
            $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');
            $response->headers->set('X-Markdown-Tokens', (string) (int) ceil(mb_strlen($markdown) / 4));
        }

        return $response;
    }
}
