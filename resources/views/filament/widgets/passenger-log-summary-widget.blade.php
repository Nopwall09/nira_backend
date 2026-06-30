<x-filament-widgets::widget>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <x-filament::card>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Ringkasan Data Penumpang
            </h2>
            <div class="w-full" style="max-width:180px;">
                {{ $this->form }}
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex justify-center items-center">
                <div class="bg-gray-900 rounded shadow p-4 w-full max-w-xs">
                    <div class="flex flex-col items-center">
                        <i class="fa-solid fa-user text-blue-400 text-3xl mb-2"></i>
                        <div class="text-sm text-gray-400">Penumpang Umum</div>
                        <div class="text-2xl font-bold text-blue-400">{{ $generalCount }}</div>
                    </div>
                </div>
            </div>
            <div class="flex justify-center items-center">
                <div class="bg-gray-900 rounded shadow p-4 w-full max-w-xs">
                    <div class="flex flex-col items-center">
                        <i class="fa-solid fa-graduation-cap text-green-400 text-3xl mb-2"></i>
                        <div class="text-sm text-gray-400">Penumpang Sekolah (Berangkat)</div>
                        <div class="text-2xl font-bold text-green-400">{{ $studentDepartCount ?? '-' }}</div>
                        <div class="text-sm text-gray-400 mt-2">Penumpang Sekolah (Pulang)</div>
                        <div class="text-2xl font-bold text-green-400">{{ $studentReturnCount ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="flex justify-center items-center">
                <div class="bg-gray-900 rounded shadow p-4 w-full max-w-xs">
                    <div class="flex flex-col items-center">
                        <i class="fa-solid fa-users text-yellow-400 text-3xl mb-2"></i>
                        <div class="text-sm text-gray-400">Total Keseluruhan</div>
                        <div class="text-2xl font-bold text-yellow-400">{{ $totalCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>
