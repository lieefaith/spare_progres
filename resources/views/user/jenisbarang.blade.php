@extends('layouts.user')

@section('title', 'Pilih Sparepart')

@section('content')
<div class="py-8 px-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Sparepart</h1>
        <p class="text-gray-600 mt-2">Pilih jenis sparepart yang tersedia</p>
    </div>

    <!-- Filter -->
    <div class="mb-8 bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter Sparepart</h3>
        <div class="flex flex-wrap gap-6 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select id="filter-kategori" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm py-2.5">
                    <option value="">Semua Kategori</option>
                    <option value="aset" {{ request('kategori') == 'aset' ? 'selected' : '' }}>Aset</option>
                    <option value="non-aset" {{ request('kategori') == 'non-aset' ? 'selected' : '' }}>Non-Aset</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="filter-status" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm py-2.5">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <button onclick="clearFilters()" class="px-4 py-2.5 text-sm text-gray-600 hover:text-gray-800 transition-colors duration-200">
                Reset Filter
            </button>
        </div>
    </div>

    <!-- Card Grid with Expandable Details -->
    <div class="space-y-6">
        @forelse ($jenisBarang as $jenis)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                <!-- Card Header -->
                <div 
                    class="p-6 cursor-pointer transition-all duration-300 hover:bg-gray-50"
                    onclick="toggleDetail({{ $jenis->id }})"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-gray-900">{{ $jenis->nama }}</h3>
                                <div class="flex items-center space-x-4 mt-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $jenis->kategori === 'aset' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($jenis->kategori ?? '-') }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        {{ $jenis->listBarang->count() }} varian tipe
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-500">Klik untuk detail</span>
                            <svg id="icon-{{ $jenis->id }}" class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Expandable Detail Section -->
                <div id="detail-{{ $jenis->id }}" class="hidden border-t border-gray-100">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-800">Detail Tipe Sparepart</h4>
                            <button 
                                onclick="toggleDetail({{ $jenis->id }})"
                                class="text-sm text-gray-500 hover:text-gray-700 transition-colors duration-200 flex items-center space-x-1"
                            >
                                <span>Tutup</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div id="content-{{ $jenis->id }}" class="min-h-[100px] flex items-center justify-center">
                            <div class="text-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-2"></div>
                                <p class="text-gray-500">Memuat detail...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-xl shadow-sm">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada jenis barang</h3>
                <p class="text-gray-500">Tidak ada sparepart yang sesuai dengan filter yang dipilih.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
let currentOpenDetail = null;

function getFilters() {
    return {
        kategori: document.getElementById('filter-kategori').value,
        status: document.getElementById('filter-status').value
    };
}

function toggleDetail(jenisId) {
    const detailElement = document.getElementById(`detail-${jenisId}`);
    const iconElement = document.getElementById(`icon-${jenisId}`);
    const contentElement = document.getElementById(`content-${jenisId}`);

    // Close previously opened detail
    if (currentOpenDetail && currentOpenDetail !== jenisId) {
        const prevDetail = document.getElementById(`detail-${currentOpenDetail}`);
        const prevIcon = document.getElementById(`icon-${currentOpenDetail}`);
        if (prevDetail) {
            prevDetail.classList.add('hidden');
            prevIcon.classList.remove('rotate-180');
        }
    }

    // Toggle current detail
    if (detailElement.classList.contains('hidden')) {
        // Open detail
        detailElement.classList.remove('hidden');
        iconElement.classList.add('rotate-180');
        currentOpenDetail = jenisId;

        // Load content if not already loaded
        if (contentElement.innerHTML.includes('Memuat detail')) {
            loadDetailContent(jenisId, contentElement);
        }
    } else {
        // Close detail
        detailElement.classList.add('hidden');
        iconElement.classList.remove('rotate-180');
        currentOpenDetail = null;
    }
}

function loadDetailContent(jenisId, contentElement) {
    const filters = getFilters();
    const params = new URLSearchParams(filters).toString();
    const url = `/user/sparepart/jenis/${jenisId}/detail` + (params ? '?' + params : '');

    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            contentElement.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading detail:', error);
            contentElement.innerHTML = `
                <div class="text-center py-8 text-red-600">
                    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <p>Gagal memuat detail sparepart.</p>
                    <button onclick="loadDetailContent(${jenisId}, contentElement)" 
                            class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm">
                        Coba Lagi
                    </button>
                </div>
            `;
        });
}

function clearFilters() {
    document.getElementById('filter-kategori').value = '';
    document.getElementById('filter-status').value = '';
    
    const url = new URL(window.location);
    url.searchParams.delete('kategori');
    url.searchParams.delete('status');
    window.location.href = url;
}

// Filter event listeners
document.getElementById('filter-kategori').addEventListener('change', function () {
    const url = new URL(window.location);
    if (this.value) url.searchParams.set('kategori', this.value);
    else url.searchParams.delete('kategori');
    window.location.href = url;
});

document.getElementById('filter-status').addEventListener('change', function () {
    const url = new URL(window.location);
    if (this.value) url.searchParams.set('status', this.value);
    else url.searchParams.delete('status');
    window.location.href = url;
});
</script>

<style>
.rotate-180 {
    transform: rotate(180deg);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection