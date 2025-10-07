<div class="space-y-6">
    @if(count($tipes) > 0)
        <!-- Wide 4 Column Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            @foreach ($tipes as $tipe)
                <div class="bg-white rounded-xl p-6 hover:shadow-xl transition-all duration-300 border-2 min-h-[140px] flex flex-col justify-between
                    {{ $tipe['status'] === 'Tersedia' 
                        ? 'border-green-200 hover:border-green-300 bg-gradient-to-br from-white to-green-50' 
                        : 'border-red-200 hover:border-red-300 bg-gradient-to-br from-white to-red-50' }}">
                    
                    <!-- Tipe Name -->
                    <h5 class="font-bold text-gray-900 text-xl mb-4 line-clamp-2 leading-tight">
                        {{ $tipe['nama_tipe'] }}
                    </h5>
                    
                    <!-- Status -->
                    <div class="flex items-center justify-between">
                        <span class="text-base text-gray-600 font-medium">Status:</span>
                        <span class="text-lg font-bold
                            {{ $tipe['status'] === 'Tersedia' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $tipe['status'] }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Summary Footer -->
        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between text-sm">
                <div class="text-gray-600">
                    Total <span class="font-semibold text-gray-900">{{ count($tipes) }}</span> tipe sparepart ditemukan
                </div>
                <div class="flex items-center space-x-6">
                    <span class="flex items-center text-green-600 font-semibold">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        Tersedia: {{ collect($tipes)->where('status', 'Tersedia')->count() }}
                    </span>
                    <span class="flex items-center text-red-600 font-semibold">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                        Habis: {{ collect($tipes)->where('status', '!=', 'Tersedia')->count() }}
                    </span>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-xl border-2 border-gray-200">
            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-600 mb-3">Tidak ada data</h3>
            <p class="text-gray-500 text-lg">Tidak ada tipe sparepart yang ditemukan</p>
        </div>
    @endif
</div>