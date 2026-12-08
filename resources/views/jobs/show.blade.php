<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Lowongan') }}
            </h2>
            <a href="{{ route('jobs.index') }}"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                Kembali ke Daftar Lowongan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="rounded-md bg-green-100 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <div class="flex items-start gap-4">
                        @if($job->logo)
                            <img src="{{ asset('storage/' . $job->logo) }}"
                                alt="Logo {{ $job->company }}"
                                class="h-20 w-20 rounded-lg object-cover border border-gray-200">
                        @endif
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $job->title }}</h3>
                            <p class="text-base font-medium text-indigo-600">{{ $job->company }}</p>
                            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600">
                                <span><strong>Lokasi:</strong> {{ $job->location }}</span>
                                <span>
                                    <strong>Gaji:</strong>
                                    {{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : 'Negosiasi' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">
                            Deskripsi Pekerjaan
                        </h4>
                        <p class="text-gray-700 whitespace-pre-line">{{ $job->description }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Lamar Pekerjaan Ini</h4>

                    <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <x-input-label for="cv" value="Upload CV (PDF, maks. 2MB)" />
                            <input id="cv"
                                name="cv"
                                type="file"
                                accept="application/pdf,.pdf"
                                required
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:py-2 file:px-4 file:text-indigo-600 hover:file:bg-indigo-100" />
                            <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                        </div>

                        <div>
                            <x-primary-button>
                                Kirim Lamaran
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
