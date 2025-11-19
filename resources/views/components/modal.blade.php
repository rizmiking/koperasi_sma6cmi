<!-- Komponen Modal -->
<div x-data="{ open: false, title: '', content: '' }"
     x-init="$wire.on('open-modal', ({ title, content }) => { open = true; this.title = title; this.content = content; })"
     @close.stop="open = false"
     @keydown.escape.window="open = false"
     x-show="open"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">

    <!-- Background Overlay -->
    <div x-show="open" class="fixed inset-0 transform transition-all"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
    </div>

    <!-- Modal Dialog -->
    <div x-show="open"
         class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle w-full sm:max-w-xl md:max-w-3xl lg:max-w-4xl">
            <!-- Modal Header -->
            <div class="bg-koperasi-yellow px-4 py-4 sm:px-6 flex justify-between items-center rounded-t-xl">
                <h3 class="text-lg leading-6 font-bold text-gray-800" x-text="title">
                    Judul Modal
                </h3>
                <button @click="open = false" class="text-gray-800 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Body (Slot Konten) -->
            <div class="p-6 overflow-y-auto max-h-[80vh]">
                <!-- Konten form akan dimasukkan ke sini (misalnya form Anggota) -->
                {{ $slot }}
            </div>

            <!-- Modal Footer (Opsional, jika ada tombol default) -->
            <!-- <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" @click="open = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Tutup
                </button>
            </div> -->
        </div>
    </div>
</div>