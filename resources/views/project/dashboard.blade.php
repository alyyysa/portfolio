<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="container mt-4">

        <div class="row g-4 mb-4">
            <div class="col-md-2">
                <x-stat-card label="Total Projects" :value="$totalProjects" />
            </div>
            <div class="col-md-2">
                <x-stat-card label="Published" :value="$totalPublished" color="text-green-600" />
            </div>
            <div class="col-md-2">
                <x-stat-card label="Draft" :value="$totalDraft" color="text-yellow-600" />
            </div>
            <div class="col-md-2">
                <x-stat-card label="Total Users" :value="$totalUsers" color="text-purple-600" />
            </div>
            <div class="col-md-2">
                <x-stat-card label="Messages" :value="$totalMessages" color="text-blue-600" />
            </div>
            <div class="col-md-2">
                <x-stat-card label="Unread" :value="$unreadMessages" color="text-red-600" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                    <span class="font-semibold text-gray-700">Status Cache</span>
                    <form action="{{ route('project.clear-cache') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-50 text-red-600 border border-red-200 rounded text-xs font-medium hover:bg-red-100 transition">
                            Bersihkan Cache
                        </button>
                    </form>
                </div>
                <div class="p-4">
                    <div class="divide-y divide-gray-100">
                        <div class="py-2 flex justify-between items-center">
                            <span class="text-sm text-gray-600">Featured Projects (<code class="text-xs bg-gray-100 px-1 py-0.5 rounded">portfolio.featured</code>)</span>
                            @if($hasFeaturedCache)
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Tersimpan</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Kosong / Expired</span>
                            @endif
                        </div>
                        <div class="py-2 flex justify-between items-center">
                            <span class="text-sm text-gray-600">Kategori Projects (<code class="text-xs bg-gray-100 px-1 py-0.5 rounded">portfolio.categories</code>)</span>
                            @if($hasCategoriesCache)
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Tersimpan</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Kosong / Expired</span>
                            @endif
                        </div>
                        <div class="py-2 flex justify-between items-center">
                            <span class="text-sm text-gray-600">Education (<code class="text-xs bg-gray-100 px-1 py-0.5 rounded">portfolio.educations</code>)</span>
                            @if(Cache::has('portfolio.educations'))
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Tersimpan</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Kosong / Expired</span>
                            @endif
                        </div>
                        <div class="py-2 flex justify-between items-center">
                            <span class="text-sm text-gray-600">Experience (<code class="text-xs bg-gray-100 px-1 py-0.5 rounded">portfolio.experiences</code>)</span>
                            @if(Cache::has('portfolio.experiences'))
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Tersimpan</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Kosong / Expired</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <span class="font-semibold text-gray-700">Status Queue Worker</span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 divide-x divide-gray-200 text-center">
                        <div class="pr-4">
                            <div class="text-3xl font-extrabold text-amber-500">{{ $pendingJobs }}</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">Job Pending (Antrean)</div>
                        </div>
                        <div class="pl-4">
                            <div class="text-3xl font-extrabold text-red-500">{{ $failedJobs }}</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">Job Failed (Gagal)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>5 Project Terbaru</strong></div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestProjects as $i => $project)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->status }}</td>
                            <td>{{ $project->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-app-layout>
