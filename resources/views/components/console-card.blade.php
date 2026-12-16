<div x-data="{
    isOpen: true,
    loading: false,
    response: null,

    init() {
        this.$watch('consoleItem.name', () => this.saveState());
        this.$watch('consoleItem.method', () => this.saveState());
        this.$watch('consoleItem.endpoint', () => this.saveState());
        this.$watch('consoleItem.headers', () => this.saveState());
        this.$watch('consoleItem.body', () => this.saveState());
    },

    async runRequest() {
        if (!consoleItem.endpoint) {
            alert('Please enter an endpoint URL or path.');
            return;
        }
        this.loading = true;
        try {
            const tokenToUse = consoleItem.token || sharedToken;

            const res = await fetch('{{ route('api-tester.run-direct') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    method: consoleItem.method,
                    endpoint: consoleItem.endpoint,
                    bearer_token: tokenToUse,
                    headers: consoleItem.headers,
                    body: consoleItem.body
                })
            });
            const data = await res.json();
            const respBody = data.data || { error: 'Request execution failed' };
            const meta = data.meta || {};

            this.response = {
                status: meta.status,
                time: meta.time,
                url: meta.url,
                body: respBody
            };

            if (data.success && respBody) {
                let extractedToken = null;

                if (typeof respBody === 'object') {
                    if (respBody.token) extractedToken = respBody.token;
                    else if (respBody.access_token) extractedToken = respBody.access_token;
                    else if (respBody.data && respBody.data.token) extractedToken = respBody.data.token;
                    else if (respBody.data && respBody.data.access_token) extractedToken = respBody.data.access_token;
                }

                if (extractedToken) {
                    sharedToken = extractedToken;
                    consoleItem.token = extractedToken;
                    this.saveState();
                }
            }
        } catch (err) {
            this.response = { error: err.message };
        } finally {
            this.loading = false;
        }
    }
}" class="bg-white border border-zinc-200/80 rounded-2xl shadow-sm overflow-hidden transition-all duration-300">

    <!-- Card Header / Title Bar -->
    <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200/80 flex items-center justify-between cursor-pointer select-none" @click="isOpen = !isOpen">
        <div class="flex items-center gap-3">
            <svg class="w-4 h-4 text-zinc-500 transition-transform duration-200" :class="isOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>

            <span class="font-black text-sm text-zinc-900 font-mono">
                Runner Console &mdash; <span class="text-indigo-600" x-text="consoleItem.name || 'Unnamed Request'"></span>
            </span>

            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider"
                :class="consoleItem.method === 'POST' ? 'bg-blue-100 text-blue-700' : (consoleItem.method === 'GET' ? 'bg-emerald-100 text-emerald-700' : (consoleItem.method === 'DELETE' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'))"
                x-text="consoleItem.method">
            </span>

            <span class="text-xs text-zinc-400 font-mono hidden sm:inline" x-text="consoleItem.endpoint"></span>
        </div>

        <div class="flex items-center gap-3" @click.stop>
            <template x-if="response && response.status">
                <span class="px-2.5 py-0.5 rounded text-xs font-black text-white" :class="response.status >= 200 && response.status < 300 ? 'bg-emerald-500' : (response.status >= 400 ? 'bg-amber-500' : 'bg-rose-500')" x-text="'HTTP ' + response.status"></span>
            </template>
            <button type="button" @click="$dispatch('remove-console', consoleItem.id)" class="p-1.5 text-zinc-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Close Console">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Body Container (Request Block + Response Block) -->
    <div x-show="isOpen" class="p-6 space-y-6">

        <!-- PART 1: REQUEST BLOCK -->
        <div class="space-y-4">
            <div class="flex items-center justify-between border-b border-zinc-100 pb-2">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                    <span>1. Request Block</span>
                </h4>
                <span class="text-xs text-zinc-400 font-mono">Form Parameters</span>
            </div>

            <!-- 3 Column Form Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Column 1: Config -->
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600">Console Request Name</label>
                        <input x-model="consoleItem.name" class="w-full mt-1 rounded-xl border-zinc-200 text-xs p-2.5 border font-medium focus:ring-2 focus:ring-indigo-500" placeholder="e.g. Login Request">
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="col-span-1">
                            <label class="text-xs font-bold text-zinc-600">Method</label>
                            <select x-model="consoleItem.method" class="w-full mt-1 rounded-xl border-zinc-200 text-xs p-2.5 border font-bold bg-zinc-50">
                                <option value="GET">GET</option>
                                <option value="POST">POST</option>
                                <option value="PUT">PUT</option>
                                <option value="DELETE">DELETE</option>
                                <option value="PATCH">PATCH</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs font-bold text-zinc-600">Endpoint Path</label>
                            <input x-model="consoleItem.endpoint" class="w-full mt-1 rounded-xl border-zinc-200 text-xs p-2.5 border font-mono" placeholder="{{ ($p = trim((string) config('api-tester.api_prefix', '/api/v1'), '/')) !== '' ? '/' . $p . '/user' : '/user' }}">
                        </div>
                    </div>
                </div>

                <!-- Column 2: Auth & Headers -->
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600 flex items-center justify-between">
                            <span>Bearer Token</span>
                            <template x-if="sharedToken && !consoleItem.token">
                                <span class="text-[10px] text-emerald-600 font-extrabold">⚡ Auto-Inherited Token</span>
                            </template>
                        </label>
                        <input x-model="consoleItem.token" :placeholder="sharedToken ? 'Using shared login token...' : '1|sanctum_token...'" class="w-full mt-1 rounded-xl border-zinc-200 text-xs p-2.5 border font-mono">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-zinc-600">Headers JSON</label>
                        <textarea x-model="consoleItem.headers" rows="3" class="w-full mt-1 rounded-xl border-zinc-200 text-xs font-mono p-2.5 border" placeholder='{"Accept":"application/json"}'></textarea>
                    </div>
                </div>

                <!-- Column 3: Body Payload -->
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600">JSON Body</label>
                        <textarea x-model="consoleItem.body" rows="5" class="w-full mt-1 rounded-xl border-zinc-200 text-xs font-mono p-2.5 border" placeholder='{"email":"admin@example.com"}'></textarea>
                    </div>
                </div>

            </div>

            <!-- Run Request Button -->
            <div class="flex justify-end pt-2">
                <button type="button" @click="runRequest()" :disabled="loading" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-bold rounded-xl text-xs transition-all shadow-sm flex items-center gap-2">
                    <template x-if="!loading">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Run Request
                        </span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx= 12 cy=12 r=10 stroke=currentColor stroke-width=4></circle><path class=opacity-75 fill=currentColor d=M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z></path></svg>
                            Executing...
                        </span>
                    </template>
                </button>
            </div>
        </div>

        <!-- PART 2: RESPONSE BLOCK -->
        <div x-show="response !== null" class="space-y-3 pt-4 border-t border-zinc-200">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                    <span>2. Response Block</span>
                    <template x-if="response && response.status">
                        <span class="px-2.5 py-0.5 rounded text-xs font-black text-white" :class="response.status >= 200 && response.status < 300 ? 'bg-emerald-500' : (response.status >= 400 ? 'bg-amber-500' : 'bg-rose-500')" x-text="'HTTP ' + response.status"></span>
                    </template>
                    <template x-if="response && response.time">
                        <span class="text-xs font-mono text-zinc-500" x-text="'⏱️ ' + response.time"></span>
                    </template>
                </h4>

                <div class="flex items-center gap-2">
                    <button type="button" @click="navigator.clipboard.writeText(JSON.stringify(response, null, 2))" class="px-3 py-1 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 rounded-lg text-xs font-bold transition-colors">
                        Copy Response
                    </button>
                    <button type="button" @click="response = null" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-bold transition-colors">
                        Clear Response
                    </button>
                </div>
            </div>

            <template x-if="response && response.url">
                <div class="text-xs text-zinc-500 font-mono">
                    Target URL: <span class="text-zinc-800" x-text="response.url"></span>
                </div>
            </template>

            <pre class="text-xs font-mono bg-zinc-950 p-4 rounded-xl overflow-auto max-h-96 text-emerald-400 border border-zinc-800 shadow-inner" x-text="JSON.stringify(response.body ?? response, null, 2)"></pre>
        </div>

    </div>
</div>
