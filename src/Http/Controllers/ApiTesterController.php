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

         = [
            'title' => 'Mobile API Tester',
        ];

         = session('mobile_tester_requests');

        if (is_null()) {
             = storage_path('app/mobile-tester/requests_' . session()->getId() . '.json');
            if (file_exists()) {
                 = json_decode(file_get_contents(), true);
                 = ['requests'] ?? [];
                session(['mobile_tester_requests' => ]);
            } else {
                 = 'mobile_tester_requests_' . session()->getId();
                 = Cache::get(, []);
                session(['mobile_tester_requests' => ]);
            }
        }

        return view('api-tester::index', compact('seo', 'requests'));
    }

    public function store(Request )
    {
        abort_unless(app()->environment('local'), 404);

         = ->validate([
            'name' => ['required', 'string', 'max:100'],
            'method' => ['required', 'in:GET,POST,PUT,DELETE'],
            'endpoint' => ['required', 'string'],
            'bearer_token' => ['nullable', 'string'],
            'headers' => ['nullable', 'string', 'json'],
            'body' => ['nullable', 'string', 'json'],
        ]);

        if (! empty(['bearer_token'])) {
             = json_decode(['headers'] ?? '{}', true) ?: [];
            ['Authorization'] = 'Bearer ' . trim(['bearer_token']);
            ['headers'] = json_encode(, JSON_PRETTY_PRINT);
        }

         = session('mobile_tester_requests', []);
        [] = ;

        session(['mobile_tester_requests' => ]);

         = 'mobile_tester_requests_' . session()->getId();
        Cache::put(, , now()->addDay());

         = storage_path('app/mobile-tester');
        if (! is_dir()) {
            @mkdir(, 0755, true);
        }
         =  . '/requests_' . session()->getId() . '.json';
         = [
            'saved_at' => now()->toDateTimeString(),
            'requests' => ,
        ];
        file_put_contents(, json_encode(, JSON_PRETTY_PRINT));

        return redirect()
            ->route('mobile-tester.index')
            ->with('success', 'Request saved successfully');
    }

    public function runDirect(Request )
    {
        abort_unless(app()->environment('local'), 404);

         = ->validate([
            'method' => ['required', 'in:GET,POST,PUT,DELETE'],
            'endpoint' => ['required', 'string'],
            'bearer_token' => ['nullable', 'string'],
            'headers' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
        ]);

        try {
             = [];
            if (! empty(['headers'])) {
                 = json_decode(['headers'], true) ?? [];
            }
            if (! empty(['bearer_token'])) {
                ['Authorization'] = 'Bearer ' . trim(['bearer_token']);
            }

             = [];
            if (! empty(['body'])) {
                 = json_decode(['body'], true) ?? [];
            }

             = trim(['endpoint']);
             = parse_url();
             = ['path'] ?? ;
             = ['query'] ?? '';

            if (! Str::startsWith(, '/')) {
                 = '/' . ;
            }

             = Request::create( . ( ? '?' .  : ''), ['method'], );

            foreach ( as  => ) {
                ->headers->set(, );
            }
            ->headers->set('Accept', 'application/json');

             = microtime(true);
             = app()->handle();
             = round((microtime(true) - ) * 1000);

             = ->getContent();
             = json_decode(, true);

             = [
                'status' => ->getStatusCode(),
                'time' =>  . ' ms',
                'url' => url( . ( ? '?' .  : '')),
                'body' =>  ?? ,
            ];

            if (->wantsJson() || ->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' =>  ?? ,
                    'meta' => [
                        'status' => ->getStatusCode(),
                        'time' =>  . ' ms',
                        'url' => url( . ( ? '?' .  : '')),
                    ],
                ]);
            }

            session(['mobile_tester_response' => ]);
        } catch (\Throwable ) {
             = ['error' => ->getMessage()];
            if (->wantsJson() || ->ajax()) {
                return response()->json([
                    'success' => false,
                    'data' => ,
                ], 500);
            }
            session(['mobile_tester_response' => ]);
        }

        return redirect()->route('mobile-tester.index');
    }

    public function run(Request , )
    {
        abort_unless(app()->environment('local'), 404);

         = session('mobile_tester_requests', []);

        if (! isset([])) {
            abort(404);
        }

         = [];

        try {
             = [];
            if (! empty(['headers'])) {
                 = json_decode(['headers'], true) ?? [];
            }

             = [];
            if (! empty(['body'])) {
                 = json_decode(['body'], true) ?? [];
            }

             = trim(['endpoint']);
             = parse_url();
             = ['path'] ?? ;
             = ['query'] ?? '';

            if (! Str::startsWith(, '/')) {
                 = '/' . ;
            }

             = Request::create( . ( ? '?' .  : ''), ['method'], );

            foreach ( as  => ) {
                ->headers->set(, );
            }
            ->headers->set('Accept', 'application/json');

             = microtime(true);
             = app()->handle();
             = round((microtime(true) - ) * 1000);

             = ->getContent();
             = json_decode(, true);

            session([
                'mobile_tester_response' => [
                    'status' => ->getStatusCode(),
                    'time' =>  . ' ms',
                    'url' => url( . ( ? '?' .  : '')),
                    'body' =>  ?? ,
                ],
            ]);
        } catch (\Throwable ) {
            session([
                'mobile_tester_response' => [
                    'error' => ->getMessage(),
                ],
            ]);
        }

        return redirect()->route('mobile-tester.index');
    }

    public function destroy()
    {
        abort_unless(app()->environment('local'), 404);

         = session('mobile_tester_requests', []);

        if (isset([])) {
            array_splice(, , 1);
             = array_values();
            session(['mobile_tester_requests' => ]);

             = 'mobile_tester_requests_' . session()->getId();
            Cache::put(, , now()->addDay());
        }

        return redirect()
            ->route('mobile-tester.index')
            ->with('success', 'Request deleted');
    }

    public function clearAll()
    {
        abort_unless(app()->environment('local'), 404);

        session()->forget('mobile_tester_requests');

         = 'mobile_tester_requests_' . session()->getId();
        Cache::forget();

         = storage_path('app/mobile-tester/requests_' . session()->getId() . '.json');
        if (file_exists()) {
            @unlink();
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
