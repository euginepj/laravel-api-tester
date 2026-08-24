<?php

namespace Euginepj\ApiTester\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ApiTesterController extends Controller
{
    public function index()
    {
        abort_unless(app()->environment('local'), 404);

        $seo = [
            'title' => 'Mobile API Tester',
        ];

        $requests = session('mobile_tester_requests');

        if (is_null($requests)) {
            $jsonFile = storage_path('app/mobile-tester/requests_' . session()->getId() . '.json');
            if (file_exists($jsonFile)) {
                $data = json_decode(file_get_contents($jsonFile), true);
                $requests = $data['requests'] ?? [];
                session(['mobile_tester_requests' => $requests]);
            } else {
                $cacheKey = 'mobile_tester_requests_' . session()->getId();
                $requests = Cache::get($cacheKey, []);
                session(['mobile_tester_requests' => $requests]);
            }
        }

        return view('api-tester::index', compact('seo', 'requests'));
    }

    public function store(Request $request)
    {
        abort_unless(app()->environment('local'), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'method' => ['required', 'in:GET,POST,PUT,DELETE'],
            'endpoint' => ['required', 'string'],
            'bearer_token' => ['nullable', 'string'],
            'headers' => ['nullable', 'string', 'json'],
            'body' => ['nullable', 'string', 'json'],
        ]);

        if (! empty($validated['bearer_token'])) {
            $headers = json_decode($validated['headers'] ?? '{}', true) ?: [];
            $headers['Authorization'] = 'Bearer ' . trim($validated['bearer_token']);
            $validated['headers'] = json_encode($headers, JSON_PRETTY_PRINT);
        }

        $requests = session('mobile_tester_requests', []);
        $requests[] = $validated;

        session(['mobile_tester_requests' => $requests]);

        $cacheKey = 'mobile_tester_requests_' . session()->getId();
        Cache::put($cacheKey, $requests, now()->addDay());

        $dir = storage_path('app/mobile-tester');
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $jsonFile = $dir . '/requests_' . session()->getId() . '.json';
        $data = [
            'saved_at' => now()->toDateTimeString(),
            'requests' => $requests,
        ];
        file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

        return redirect()
            ->route('mobile-tester.index')
            ->with('success', 'Request saved successfully');
    }

    public function runDirect(Request $request)
    {
        abort_unless(app()->environment('local'), 404);

        $validated = $request->validate([
            'method' => ['required', 'in:GET,POST,PUT,DELETE'],
            'endpoint' => ['required', 'string'],
            'bearer_token' => ['nullable', 'string'],
            'headers' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
        ]);

        try {
            $headers = [];
            if (! empty($validated['headers'])) {
                $headers = json_decode($validated['headers'], true) ?? [];
            }
            if (! empty($validated['bearer_token'])) {
                $headers['Authorization'] = 'Bearer ' . trim($validated['bearer_token']);
            }

            $body = [];
            if (! empty($validated['body'])) {
                $body = json_decode($validated['body'], true) ?? [];
            }

            $endpoint = trim($validated['endpoint']);
            $parsed = parse_url($endpoint);
            $path = $parsed['path'] ?? $endpoint;
            $queryString = $parsed['query'] ?? '';

            if (! Str::startsWith($path, '/')) {
                $path = '/' . $path;
            }

            $subRequest = Request::create($path . ($queryString ? '?' . $queryString : ''), $validated['method'], $body);

            foreach ($headers as $key => $val) {
                $subRequest->headers->set($key, $val);
            }
            $subRequest->headers->set('Accept', 'application/json');

            $startTime = microtime(true);
            $response = app()->handle($subRequest);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $content = $response->getContent();
            $json = json_decode($content, true);

            $resData = [
                'status' => $response->getStatusCode(),
                'time' => $elapsedMs . ' ms',
                'url' => url($path . ($queryString ? '?' . $queryString : '')),
                'body' => $json ?? $content,
            ];

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $json ?? $content,
                    'meta' => [
                        'status' => $response->getStatusCode(),
                        'time' => $elapsedMs . ' ms',
                        'url' => url($path . ($queryString ? '?' . $queryString : '')),
                    ],
                ]);
            }

            session(['mobile_tester_response' => $resData]);
        } catch (\Throwable $e) {
            $resData = ['error' => $e->getMessage()];
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'data' => $resData,
                ], 500);
            }
            session(['mobile_tester_response' => $resData]);
        }

        return redirect()->route('mobile-tester.index');
    }

    public function run(Request $request, $index)
    {
        abort_unless(app()->environment('local'), 404);

        $requests = session('mobile_tester_requests', []);

        if (! isset($requests[$index])) {
            abort(404);
        }

        $reqData = $requests[$index];

        try {
            $headers = [];
            if (! empty($reqData['headers'])) {
                $headers = json_decode($reqData['headers'], true) ?? [];
            }

            $body = [];
            if (! empty($reqData['body'])) {
                $body = json_decode($reqData['body'], true) ?? [];
            }

            $endpoint = trim($reqData['endpoint']);
            $parsed = parse_url($endpoint);
            $path = $parsed['path'] ?? $endpoint;
            $queryString = $parsed['query'] ?? '';

            if (! Str::startsWith($path, '/')) {
                $path = '/' . $path;
            }

            $subRequest = Request::create($path . ($queryString ? '?' . $queryString : ''), $reqData['method'], $body);

            foreach ($headers as $key => $val) {
                $subRequest->headers->set($key, $val);
            }
            $subRequest->headers->set('Accept', 'application/json');

            $startTime = microtime(true);
            $response = app()->handle($subRequest);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $content = $response->getContent();
            $json = json_decode($content, true);

            session([
                'mobile_tester_response' => [
                    'status' => $response->getStatusCode(),
                    'time' => $elapsedMs . ' ms',
                    'url' => url($path . ($queryString ? '?' . $queryString : '')),
                    'body' => $json ?? $content,
                ],
            ]);
        } catch (\Throwable $e) {
            session([
                'mobile_tester_response' => [
                    'error' => $e->getMessage(),
                ],
            ]);
        }

        return redirect()->route('mobile-tester.index');
    }

    public function destroy($index)
    {
        abort_unless(app()->environment('local'), 404);

        $requests = session('mobile_tester_requests', []);

        if (isset($requests[$index])) {
            array_splice($requests, $index, 1);
            $requests = array_values($requests);
            session(['mobile_tester_requests' => $requests]);

            $cacheKey = 'mobile_tester_requests_' . session()->getId();
            Cache::put($cacheKey, $requests, now()->addDay());
        }

        return redirect()
            ->route('mobile-tester.index')
            ->with('success', 'Request deleted');
    }

    public function clearAll()
    {
        abort_unless(app()->environment('local'), 404);

        session()->forget('mobile_tester_requests');

        $cacheKey = 'mobile_tester_requests_' . session()->getId();
        Cache::forget($cacheKey);

        $jsonFile = storage_path('app/mobile-tester/requests_' . session()->getId() . '.json');
        if (file_exists($jsonFile)) {
            @unlink($jsonFile);
        }

        return redirect()
            ->route('mobile-tester.index')
            ->with('success', 'All saved requests cleared');
    }

    public function clearResponse()
    {
        abort_unless(app()->environment('local'), 404);

        session()->forget('mobile_tester_response');

        return redirect()
            ->route('mobile-tester.index');
    }
}
