@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-3xl font-bold text-white">Layanan API</h2>
        <p class="text-slate-400 mt-1">Kelola dokumentasi dan endpoint API Anda</p>
    </div>
    <div class="flex items-center space-x-4">
        <div class="relative">
            <input type="text" id="searchInput" onkeyup="filterServices()" placeholder="Cari API..." class="pl-10 pr-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg focus:ring-2 focus:ring-indigo-500 text-white placeholder-slate-500 text-sm">
            <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <a href="javascript:void(0)" onclick="document.getElementById('addServiceModal').classList.remove('hidden')" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-500 transition-colors shadow-lg shadow-indigo-500/30 flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Service
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($services as $service)
    <div class="glass-card rounded-xl p-6 hover:border-indigo-500/50 transition-all group relative overflow-hidden">
        <div class="flex items-center space-x-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-white/10 flex items-center justify-center text-indigo-400 font-bold text-xl uppercase shadow-inner">
                {{ substr($service->name, 0, 1) }}
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white group-hover:text-indigo-400 transition-colors">{{ $service->name }}</h3>
                    <div class="flex items-center space-x-1">
                        <button onclick="openEditServiceModal({{ $service->id }}, '{{ $service->name }}')" class="text-slate-500 hover:text-white p-1" title="Edit Layanan">
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                        <button onclick="openCredentialModal({{ $service->id }})" class="text-slate-500 hover:text-indigo-400 p-1" title="Tambah Credential">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini beserta semua credential-nya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-500 hover:text-rose-500 transition-colors p-1" title="Hapus Layanan">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <span class="text-xs text-slate-500 bg-white/5 px-2 py-0.5 rounded-full">{{ $service->credentials->count() }} Credentials</span>
            </div>
        </div>

        <div class="space-y-4">
             @foreach($service->credentials as $credential)
                 <div class="space-y-3 relative group/cred border border-white/5 rounded-lg p-3 bg-white/0 hover:bg-white/5 transition-colors">
                     <div class="flex items-center justify-between text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-white/5 pb-2 mb-2">
                         <span class="flex items-center gap-2">
                             {{ $credential->auth_type }}
                             <button onclick="toggleCredentialDetails('cred-details-{{ $credential->id }}')" class="text-slate-600 hover:text-indigo-400 focus:outline-none" title="Lihat Detail">
                                 <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                             </button>
                         </span>
                         <div class="flex items-center space-x-2"> <!-- Always visible actions -->
                            <button onclick="openEditCredentialModal({{ $credential->id }}, '{{ $credential->client_id }}', '{{ $credential->client_secret }}', '{{ $credential->auth_type }}', '{{ $credential->redirect_url }}')" class="text-slate-600 hover:text-indigo-400" title="Edit Credential">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <button onclick="openEndpointModal({{ $credential->id }})" class="text-slate-600 hover:text-emerald-400" title="Tambah Endpoint"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg></button>
                            <form action="{{ route('credentials.destroy', $credential) }}" method="POST" onsubmit="return confirm('Hapus credential ini?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-600 hover:text-rose-500" title="Hapus Credential"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                            </form>
                         </div>
                     </div>

                     <!-- Secret Details (Hidden by default) -->
                     <div id="cred-details-{{ $credential->id }}" class="hidden text-[10px] text-slate-400 space-y-1 mb-2 bg-black/20 p-2 rounded">
                         <div class="flex justify-between">
                             <span>Client ID:</span>
                             <span class="font-mono text-slate-300 select-all">{{ $credential->client_id }}</span>
                         </div>
                         <div class="flex justify-between">
                             <span>Secret:</span>
                             <span class="font-mono text-slate-300 select-all">{{ $credential->client_secret }}</span>
                         </div>
                         @if($credential->redirect_url)
                         <div class="flex justify-between">
                             <span>Redirect:</span>
                             <span class="font-mono text-slate-300 select-all truncate max-w-[150px]" title="{{ $credential->redirect_url }}">{{ $credential->redirect_url }}</span>
                         </div>
                         @endif
                     </div>
                     
                     <!-- Endpoints -->
                     @foreach($credential->endpoints as $endpoint)
                     <div class="bg-black/40 rounded-lg p-3 group/item hover:bg-black/60 transition-colors border border-white/5 relative">
                         <div class="absolute top-2 right-2 opacity-0 group-hover/item:opacity-100 transition-opacity">
                             <form action="{{ route('endpoints.destroy', $endpoint) }}" method="POST" onsubmit="return confirm('Hapus endpoint ini?');">
                                 @csrf @method('DELETE')
                                 <button type="submit" class="text-slate-600 hover:text-rose-500"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                             </form>
                         </div>
                         <div class="flex items-center justify-between mb-1 pr-6">
                             <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">{{ $endpoint->method }}</span>
                             <span class="text-xs text-slate-400">{{ $endpoint->name }}</span>
                         </div>
                         <div class="flex items-center space-x-2 mt-2">
                             <code class="text-xs text-slate-300 truncate flex-1 font-mono hover:text-white transition-colors cursor-text" title="{{ $endpoint->url }}">{{Str::limit($endpoint->url, 30)}}</code>
                             <button onclick="copyToClipboard('{{ $endpoint->url }}')" class="p-1.5 rounded-md hover:bg-white/10 text-slate-500 hover:text-indigo-400 transition-colors focus:outline-none focus:ring-1 focus:ring-indigo-500" title="Copy to Clipboard">
                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                             </button>
                         </div>
                     </div>
                     @endforeach
                 </div>
             @endforeach
             
             @if($service->credentials->isEmpty())
                <div class="text-center py-6 text-slate-500 text-sm italic">
                    Belum ada credential.
                </div>
             @endif
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-12 glass-card rounded-xl">
        <div class="w-16 h-16 mx-auto bg-white/5 rounded-full flex items-center justify-center mb-4 text-slate-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-white">Belum ada Layanan</h3>
        <p class="text-slate-400 mt-2 mb-6">Mulai dengan menambahkan layanan API pertama Anda.</p>
        <button onclick="document.getElementById('addServiceModal').classList.remove('hidden')" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg shadow-lg shadow-indigo-500/20 transition-all transform hover:scale-105">
            + Tambah Layanan Baru
        </button>
    </div>
    @endforelse
</div>

<!-- Modal Add Service -->
<div id="addServiceModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm">
    <div class="glass-card w-full max-w-md p-6 rounded-2xl shadow-2xl transform transition-all scale-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">Tambah Layanan Baru</h3>
            <button onclick="document.getElementById('addServiceModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Nama Layanan</label>
                <input type="text" name="name" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg focus:ring-2 focus:ring-indigo-500 text-white placeholder-slate-500" placeholder="Contoh: Google Maps API">
                @error('name') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('addServiceModal').classList.add('hidden')" class="px-4 py-2 text-slate-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg shadow-lg transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Service -->
<div id="editServiceModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm">
    <div class="glass-card w-full max-w-md p-6 rounded-2xl shadow-2xl transform transition-all scale-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">Edit Layanan</h3>
            <button onclick="document.getElementById('editServiceModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Nama Layanan</label>
                <input type="text" name="name" id="editServiceName" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg focus:ring-2 focus:ring-indigo-500 text-white placeholder-slate-500">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('editServiceModal').classList.add('hidden')" class="px-4 py-2 text-slate-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg shadow-lg transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Add Credential -->
<div id="addCredentialModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-2xl shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">Tambah Credential</h3>
            <button onclick="document.getElementById('addCredentialModal').classList.add('hidden')" class="text-slate-400 hover:text-white">X</button>
        </div>
        <form action="{{ route('credentials.store') }}" method="POST">
            @csrf
            <input type="hidden" name="service_id" id="modalServiceId" value="{{ old('service_id') }}">
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Auth Type</label>
                <select name="auth_type" class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg focus:ring-2 focus:ring-indigo-500 text-white">
                    <option value="OAuth2">OAuth2</option>
                    <option value="API Key">API Key</option>
                    <option value="Basic Auth">Basic Auth</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Client ID / Key</label>
                    <input type="text" name="client_id" value="{{ old('client_id') }}" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                    @error('client_id') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Client Secret</label>
                    <input type="text" name="client_secret" value="{{ old('client_secret') }}" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                    @error('client_secret') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
             <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Redirect URL (Optional)</label>
                <input type="text" name="redirect_url" value="{{ old('redirect_url') }}" class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                @error('redirect_url') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('addCredentialModal').classList.add('hidden')" class="px-4 py-2 text-slate-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Credential -->
<div id="editCredentialModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-2xl shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">Edit Credential</h3>
            <button onclick="document.getElementById('editCredentialModal').classList.add('hidden')" class="text-slate-400 hover:text-white">X</button>
        </div>
        <form id="editCredentialForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Auth Type</label>
                <select name="auth_type" id="editCredAuthType" class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg focus:ring-2 focus:ring-indigo-500 text-white">
                    <option value="OAuth2">OAuth2</option>
                    <option value="API Key">API Key</option>
                    <option value="Basic Auth">Basic Auth</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Client ID / Key</label>
                    <input type="text" name="client_id" id="editCredClientId" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                    @error('client_id') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Client Secret</label>
                    <input type="text" name="client_secret" id="editCredClientSecret" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                    @error('client_secret') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
             <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Redirect URL (Optional)</label>
                <input type="text" name="redirect_url" id="editCredRedirectUrl" class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                @error('redirect_url') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('editCredentialModal').classList.add('hidden')" class="px-4 py-2 text-slate-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<div id="addEndpointModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-2xl shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">Tambah Endpoint</h3>
            <button onclick="document.getElementById('addEndpointModal').classList.add('hidden')" class="text-slate-400 hover:text-white">X</button>
        </div>
        <form action="{{ route('endpoints.store') }}" method="POST">
            @csrf
            <input type="hidden" name="credential_id" id="modalCredentialId" value="{{ old('credential_id') }}">
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Nama Endpoint</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white" placeholder="Misal: Get User Profile">
                @error('name') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="grid grid-cols-4 gap-4 mb-4">
                <div class="col-span-1">
                    <label class="block text-sm font-medium text-slate-300 mb-1">Method</label>
                    <select name="method" class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white">
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                </div>
                <div class="col-span-3">
                    <label class="block text-sm font-medium text-slate-300 mb-1">URL</label>
                    <input type="url" name="url" value="{{ old('url') }}" required class="w-full px-4 py-2 bg-slate-800/50 border border-slate-700 rounded-lg text-white" placeholder="https://api.example.com/v1/user">
                    @error('url') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('addEndpointModal').classList.add('hidden')" class="px-4 py-2 text-slate-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<!-- Scripts -->
<!-- Toast Notification -->
<div id="toast" class="fixed bottom-6 right-6 px-4 py-3 rounded-lg glass border transform translate-y-20 opacity-0 transition-all duration-300 flex items-center shadow-xl z-50">
    <div id="toast-icon">
        <!-- Icons handled by JS -->
    </div>
    <span id="toast-message" class="font-medium ml-2"></span>
</div>

<script>
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const iconDiv = document.getElementById('toast-icon');
        const msgSpan = document.getElementById('toast-message');

        // Reset classes
        toast.className = "fixed bottom-6 right-6 px-4 py-3 rounded-lg glass border transform translate-y-20 opacity-0 transition-all duration-300 flex items-center shadow-xl z-50";

        if (type === 'success') {
            toast.classList.add('bg-emerald-500/20', 'border-emerald-500/50', 'text-emerald-200');
            iconDiv.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        } else if (type === 'error') {
            toast.classList.add('bg-rose-500/20', 'border-rose-500/50', 'text-rose-200');
            iconDiv.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
        }

        msgSpan.textContent = message;

        // Show
        setTimeout(() => {
            toast.classList.remove('translate-y-20', 'opacity-0');
        }, 100);

        // Hide
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('URL berhasil disalin!', 'success');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            showToast('Gagal menyalin URL', 'error');
        });
    }

    function openEditServiceModal(id, name) {
        document.getElementById('editServiceModal').classList.remove('hidden');
        document.getElementById('editServiceForm').action = '/services/' + id;
        document.getElementById('editServiceName').value = name;
    }

    function toggleCredentialDetails(id) {
        const element = document.getElementById(id);
        element.classList.toggle('hidden');
    }

    function openEditCredentialModal(id, clientId, clientSecret, authType, redirectUrl) {
        document.getElementById('editCredentialModal').classList.remove('hidden');
        document.getElementById('editCredentialForm').action = '/credentials/' + id;
        document.getElementById('editCredClientId').value = clientId;
        document.getElementById('editCredClientSecret').value = clientSecret;
        document.getElementById('editCredAuthType').value = authType;
        document.getElementById('editCredRedirectUrl').value = redirectUrl || '';
    }

    function openCredentialModal(serviceId) {
        document.getElementById('modalServiceId').value = serviceId;
        document.getElementById('addCredentialModal').classList.remove('hidden');
    }

    function openEndpointModal(credentialId) {
        document.getElementById('modalCredentialId').value = credentialId;
        document.getElementById('addEndpointModal').classList.remove('hidden');
    }

    // Auto-open modals and show errors
    @if ($errors->any())
        showToast('Terdapat kesalahan pada input Anda.', 'error');
        
        @if ($errors->has('name') && request()->isMethod('put'))
            document.getElementById('editServiceModal').classList.remove('hidden');
            document.getElementById('editServiceForm').action = '/services/' + "{{ old('id') }}";
            document.getElementById('editServiceName').value = "{{ old('name') }}";
        @endif

        @if ((($errors->has('client_id') || $errors->has('client_secret')) && request()->isMethod('put')))
             // Re-open Edit Credential Modal
             // Since we rely on passing ID to action via JS, recovering state is tricky without the ID available cleanly.
             // But if we fail here, user likely just clicked save on an open modal. 
             // Ideally we need to preserve the ID or use session.
             // For now, let user reopen.
             showToast('Gagal update credential. Cek input.', 'error');
        @elseif ($errors->has('client_id') || $errors->has('client_secret') || $errors->has('auth_type'))
            document.getElementById('addCredentialModal').classList.remove('hidden');
            @if(old('service_id'))
                document.getElementById('modalServiceId').value = "{{ old('service_id') }}";
            @endif
        @endif

        @if ($errors->has('credential_id') || $errors->has('url') || $errors->has('method'))
            document.getElementById('addEndpointModal').classList.remove('hidden');
            @if(old('credential_id'))
                document.getElementById('modalCredentialId').value = "{{ old('credential_id') }}";
            @endif
        @endif

        @if ($errors->has('name') && !$errors->has('url') && request()->isMethod('post')) 
            // Assuming Service name error vs Endpoint name error. 
            // Service only has 'name'. Endpoint has 'name', 'url', 'method'.
            // Simple heuristic to differentiate.
            document.getElementById('addServiceModal').classList.remove('hidden');
        @endif
    @endif

    // Show Success Message from Session
    @if (session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    function filterServices() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toLowerCase();
        let services = document.getElementsByClassName('glass-card'); // Targeting the wrapper

        for (let i = 0; i < services.length; i++) {
            let serviceName = services[i].getElementsByTagName('h3')[0];
            if (serviceName) {
                let txtValue = serviceName.textContent || serviceName.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    services[i].style.display = "";
                } else {
                    services[i].style.display = "none";
                }
            }
        }
    }
</script>
@endsection
