<x-api-tester::layout>
    <script>
        document.addEventListener('alpine:init', () => {
            const rawPrefix = @json(config('api-tester.api_prefix', '/api/v1'));
            const apiPrefix = '/' + String(rawPrefix || '').replace(/^\/+|\/+$/g, '');
            const configuredDefaults = @json(config('api-tester.default_requests', []));

            const resolveEndpoint = (endpoint) => {
                if (!endpoint) return (apiPrefix === '/' ? '' : apiPrefix) + '/user';
                if (/^https?:\/\//i.test(endpoint)) return endpoint;
                const cleanPath = '/' + String(endpoint).replace(/^\/+/, '');
                return (apiPrefix === '/' ? '' : apiPrefix) + cleanPath;
            };

            Alpine.data('apiTesterApp', () => ({
                consoles: [],
                sharedToken: '',
                TTL_MS: 3 * 60 * 60 * 1000,

                init() {
                    this.loadState();
                    this.$watch('consoles', () => this.saveState());
                    this.$watch('sharedToken', () => this.saveState());
                },

                loadState() {
                    const raw = localStorage.getItem('api_tester_ttl_v1');
                    if (raw) {
                        try {
                            const parsed = JSON.parse(raw);
                            const timestamp = parsed.timestamp || 0;
                            if (Date.now() - timestamp < this.TTL_MS) {
                                this.consoles = parsed.consoles || [];
                                this.sharedToken = parsed.sharedToken || '';
                                if (this.consoles.length > 0) return;
                            }
                        } catch (e) {
                            localStorage.removeItem('api_tester_ttl_v1');
                        }
                    }
                    this.resetDefaults();
                },

                saveState() {
                    localStorage.setItem('api_tester_ttl_v1', JSON.stringify({
                        timestamp: Date.now(),
                        sharedToken: this.sharedToken,
                        consoles: this.consoles
                    }));
                },

                resetDefaults() {
                    this.sharedToken = '';
                    this.consoles = configuredDefaults.map((item, idx) => ({
                        id: Date.now() + idx + 1,
                        name: item.name || ('Console #' + (idx + 1)),
                        method: item.method || 'GET',
                        endpoint: resolveEndpoint(item.endpoint),
                        token: '',
                        headers: item.headers || JSON.stringify({ "Accept": "application/json" }, null, 2),
                        body: item.body || '{}'
                    }));
                    this.saveState();
                },

                addConsole(initialEndpoint = null, initialMethod = 'GET') {
                    const endpoint = initialEndpoint ? resolveEndpoint(initialEndpoint) : resolveEndpoint('/user');
                    this.consoles.push({
                        id: Date.now() + Math.random(),
                        name: 'Console #' + (this.consoles.length + 1),
                        method: initialMethod,
                        endpoint: endpoint,
                        token: '',
                        headers: JSON.stringify({ "Accept": "application/json" }, null, 2),
                        body: initialMethod === 'POST' ? JSON.stringify({ "email": "admin@example.com", "password": "password123" }, null, 2) : '{}'
                    });
                    this.saveState();
                },

                removeConsole(id) {
                    this.consoles = this.consoles.filter(c => c.id !== id);
                    this.saveState();
                },

                clearAll() {
                    this.consoles = [];
                    this.sharedToken = '';
                    localStorage.removeItem('api_tester_ttl_v1');
                }
            }));
        });
    </script>

    <div class="max-w-6xl mx-auto px-6 py-16" x-data="apiTesterApp" @remove-console.window="removeConsole($event.detail)">
        <article class="space-y-8">
            <!-- Page Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200/60 pb-6">
                <div class="space-y-1 text-center sm:text-left">
                    <span class="text-xs font-bold tracking-widest text-indigo-600 uppercase">
                        Laravel Package &bull; euginepj/laravel-api-tester
                    </span>
                    <h1 class="text-3xl md:text-5xl font-extrabold text-zinc-900 tracking-tight">
                        API Tester Console
                    </h1>
                </div>
                <div class="flex items-center gap-3 justify-center sm:justify-end">
                    <button type="button" @click="resetDefaults()" class="px-4 py-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-bold rounded-xl transition-all cursor-pointer">
                        Reset to Defaults
                    </button>
                    <button type="button" @click="clearAll()" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold rounded-xl transition-all cursor-pointer">
                        Clear All Consoles
                    </button>
                </div>
            </header>

            <!-- Dynamic Console Cards Stack -->
            <div class="space-y-6">
                <template x-for="(consoleItem, index) in consoles" :key="consoleItem.id">
                    @include('api-tester::components.console-card')
                </template>
            </div>

            <!-- Bottom Action: Add API Test Console Button -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-zinc-200/60">
                <button type="button" @click="addConsole()" class="w-full sm:w-auto px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl text-xs transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    <span>Add API Test Console</span>
                </button>
            </div>
        </article>
    </div>
</x-api-tester::layout>
