<?php

namespace App\Http\Controllers;

use App\Support\SiteProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** llms.txt, the MCP server card and a small read-only MCP server (Streamable HTTP, stateless). */
class AgentController extends Controller
{
    private const PROTOCOL = '2025-06-18';
    private const VERSION = '1.0.0';

    public function llms(): Response
    {
        return response(SiteProfile::llmsTxt(), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function serverCard(): JsonResponse
    {
        return response()->json([
            'name' => 'danova-digital',
            'version' => self::VERSION,
            'description' => 'Info bisnis, portofolio, dan tautan kontak Danova Digital, studio pembuatan website di Indonesia. Baca-saja.',
            'serverInfo' => ['name' => 'danova-digital', 'title' => 'Danova Digital', 'version' => self::VERSION],
            'protocolVersion' => self::PROTOCOL,
            'documentationUrl' => url('/llms.txt'),
            'transport' => ['type' => 'streamable-http', 'endpoint' => url('/mcp')],
            'capabilities' => ['tools' => ['listChanged' => false]],
            'authentication' => ['required' => false],
            'tools' => array_map(fn ($t) => ['name' => $t['name'], 'description' => $t['description']], $this->tools()),
        ], 200, ['Access-Control-Allow-Origin' => '*'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function mcp(Request $request): Response|JsonResponse
    {
        $msg = $request->json()->all();
        if (!is_array($msg) || ($msg['jsonrpc'] ?? null) !== '2.0' || !isset($msg['method'])) {
            return $this->error(null, -32600, 'Invalid Request');
        }

        $id = $msg['id'] ?? null;
        // Notifications carry no id and get no body back.
        if (!array_key_exists('id', $msg)) {
            return response('', 202);
        }

        $params = (array) ($msg['params'] ?? []);

        return match ($msg['method']) {
            'initialize' => $this->result($id, [
                'protocolVersion' => self::PROTOCOL,
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => 'danova-digital', 'title' => 'Danova Digital', 'version' => self::VERSION],
                'instructions' => 'Gunakan tools untuk membaca info Danova Digital: profil bisnis, portofolio, tanya jawab, dan tautan WhatsApp. Semua baca-saja.',
            ]),
            'ping' => $this->result($id, new \stdClass()),
            'tools/list' => $this->result($id, ['tools' => $this->tools()]),
            'tools/call' => $this->call($id, $params),
            default => $this->error($id, -32601, 'Method not found'),
        };
    }

    private function call(mixed $id, array $params): JsonResponse
    {
        $args = (array) ($params['arguments'] ?? []);
        foreach (['slug', 'message'] as $key) {
            if (isset($args[$key]) && !is_string($args[$key])) {
                return $this->error($id, -32602, "Invalid arguments: {$key} must be a string");
            }
        }

        $data = match ($params['name'] ?? null) {
            'get_business_info' => SiteProfile::business(),
            'list_projects' => ['projects' => SiteProfile::projects()],
            'get_project' => SiteProfile::project((string) ($args['slug'] ?? '')),
            'list_faqs' => ['faqs' => SiteProfile::faqs()],
            'get_whatsapp_link' => ['url' => SiteProfile::whatsappLink($args['message'] ?? null)],
            default => false,
        };

        if ($data === false) {
            return $this->error($id, -32602, 'Unknown tool');
        }

        $text = $data === null
            ? 'Tidak ditemukan.'
            : json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return $this->result($id, ['content' => [['type' => 'text', 'text' => $text]], 'isError' => $data === null]);
    }

    private function tools(): array
    {
        $none = ['type' => 'object', 'properties' => new \stdClass()];
        $readOnly = ['readOnlyHint' => true, 'openWorldHint' => false];

        return [
            ['name' => 'get_business_info', 'description' => 'Profil Danova Digital: deskripsi, email, WhatsApp, jam respons, kota, alamat, dan profil sosial.', 'inputSchema' => $none, 'annotations' => $readOnly],
            ['name' => 'list_projects', 'description' => 'Daftar hasil karya (portofolio) yang sudah dipublikasikan.', 'inputSchema' => $none, 'annotations' => $readOnly],
            ['name' => 'get_project', 'description' => 'Detail satu hasil karya: klien, bidang, tantangan, solusi, dan fitur.', 'inputSchema' => ['type' => 'object', 'properties' => ['slug' => ['type' => 'string', 'description' => 'Slug karya dari list_projects.']], 'required' => ['slug']], 'annotations' => $readOnly],
            ['name' => 'list_faqs', 'description' => 'Pertanyaan yang sering diajukan beserta jawabannya.', 'inputSchema' => $none, 'annotations' => $readOnly],
            ['name' => 'get_whatsapp_link', 'description' => 'Tautan WhatsApp untuk menghubungi Danova, dengan pesan awal opsional. Hanya membuat tautan, tidak mengirim pesan.', 'inputSchema' => ['type' => 'object', 'properties' => ['message' => ['type' => 'string', 'description' => 'Pesan awal (opsional).']]], 'annotations' => $readOnly],
        ];
    }

    private function result(mixed $id, mixed $result): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result], 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function error(mixed $id, int $code, string $message): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]], 200);
    }
}
