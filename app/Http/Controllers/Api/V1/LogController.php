<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\Abilities;
use Illuminate\Http\JsonResponse;

class LogController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize(Abilities::LOG_VIEW);

        $level   = request()->string('level')->toString() ?: null;
        $perPage = min(request()->integer('per_page', 50), 200);
        $page    = max(request()->integer('page', 1), 1);

        ['data' => $data, 'total' => $total] = $this->parse($level, $perPage, $page);

        return response()->json([
            'status'  => true,
            'message' => '',
            'data'    => $data,
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) ceil($total / $perPage),
            ],
        ]);
    }

    public function clear(): JsonResponse
    {
        $this->authorize(Abilities::LOG_CLEAR);

        $path = storage_path('logs/laravel.log');

        if (file_exists($path)) {
            file_put_contents($path, '');
        }

        return response()->json(['status' => true, 'message' => 'Log cleared.', 'data' => null]);
    }

    private function parse(?string $levelFilter, int $perPage, int $page): array
    {
        $path = storage_path('logs/laravel.log');

        if (! file_exists($path)) {
            return ['data' => [], 'total' => 0];
        }

        $size     = filesize($path);
        $readSize = min($size, 2 * 1024 * 1024); // last 2 MB

        $fh = fopen($path, 'r');
        fseek($fh, max(0, $size - $readSize));
        $content = fread($fh, $readSize);
        fclose($fh);

        $lines   = explode("\n", $content);
        $entries = [];
        $current = null;
        $pattern = '/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] \w+\.(\w+): (.*)/';

        foreach ($lines as $line) {
            if (preg_match($pattern, $line, $m)) {
                if ($current !== null) {
                    $entries[] = $this->finalise($current);
                }
                $current = [
                    'timestamp' => $m[1],
                    'level'     => strtolower($m[2]),
                    'message'   => $m[3],
                    'context'   => '',
                ];
            } elseif ($current !== null && trim($line) !== '') {
                $current['context'] .= $line . "\n";
            }
        }

        if ($current !== null) {
            $entries[] = $this->finalise($current);
        }

        $entries = array_reverse($entries); // newest first

        if ($levelFilter && $levelFilter !== 'all') {
            $entries = array_values(array_filter($entries, fn ($e) => $e['level'] === $levelFilter));
        }

        $total = count($entries);
        $data  = array_slice($entries, ($page - 1) * $perPage, $perPage);

        return compact('data', 'total');
    }

    private function finalise(array $entry): array
    {
        $entry['context'] = trim($entry['context']);
        return $entry;
    }
}
