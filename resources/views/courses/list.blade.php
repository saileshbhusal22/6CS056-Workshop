<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Courses Catalog</h1>
            <p class="mt-1 text-sm text-slate-500">View, search, and manage your training institute courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-xs">
            + Add Course
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/70">
            <label for="course-search" class="block text-sm font-medium text-slate-700 mb-1.5">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search courses by name..."
                autocomplete="off"
                class="block w-full md:max-w-md rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left border-collapse">
                <thead class="bg-slate-100 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-200 text-sm">
                    @forelse($courseList as $courseItem)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $courseItem->id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $courseItem->name }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $courseItem->duration }} weeks</td>
                            <td class="px-4 py-3 text-slate-700 font-medium whitespace-nowrap">Rs. {{ number_format($courseItem->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    {{ $courseItem->difficulty === 'Easy' ? 'bg-emerald-100 text-emerald-800' : ($courseItem->difficulty === 'Hard' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $courseItem->difficulty }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $courseItem->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('courses.show', $courseItem) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                                <a href="{{ route('courses.edit', $courseItem) }}" class="text-amber-600 hover:text-amber-900 font-medium">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $courseItem)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const courseSearchBox = document.querySelector('#course-search');
        const courseTableBody = document.querySelector('#course-results');
        let courseDebounceTimer = null;
        let activeCourseAbort = null;

        function escapeCourseHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function difficultyBadgeClass(level) {
            if (level === 'Easy') return 'bg-emerald-100 text-emerald-800';
            if (level === 'Hard') return 'bg-rose-100 text-rose-800';
            return 'bg-amber-100 text-amber-800';
        }

        function buildCourseRow(item) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const formattedFee = Number(item.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const activeLabel = item.is_active ? 'Yes' : 'No';

            return `
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${item.id}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeCourseHtml(item.name)}</td>
                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${item.duration} weeks</td>
                    <td class="px-4 py-3 text-slate-700 font-medium whitespace-nowrap">Rs. ${formattedFee}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ${difficultyBadgeClass(item.difficulty)}">
                            ${escapeCourseHtml(item.difficulty)}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-600">${activeLabel}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="/courses/${item.id}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                        <a href="/courses/${item.id}/edit" class="text-amber-600 hover:text-amber-900 font-medium">Edit</a>
                        <form action="/courses/${item.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-rose-600 text-white hover:bg-rose-700 transition cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function fetchMatchingCourses(keyword) {
            if (activeCourseAbort) {
                activeCourseAbort.abort();
            }
            activeCourseAbort = new AbortController();

            const queryParams = new URLSearchParams();
            if (keyword.trim() !== '') {
                queryParams.set('search', keyword.trim());
            }

            const endpointUrl = `/courses/search${queryParams.toString() ? '?' + queryParams.toString() : ''}`;

            try {
                const response = await fetch(endpointUrl, {
                    headers: { Accept: 'application/json' },
                    signal: activeCourseAbort.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const matchedRecords = await response.json();

                if (!Array.isArray(matchedRecords) || matchedRecords.length === 0) {
                    courseTableBody.innerHTML = '<tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td></tr>';
                    return;
                }

                courseTableBody.innerHTML = matchedRecords.map(buildCourseRow).join('');
            } catch (err) {
                if (err.name === 'AbortError') {
                    return;
                }
                courseTableBody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-rose-600 font-medium">Failed to load courses. Please check your connection and try again.</td></tr>';
            }
        }

        courseSearchBox.addEventListener('input', function () {
            clearTimeout(courseDebounceTimer);
            const currentTerm = this.value;
            courseDebounceTimer = setTimeout(() => {
                fetchMatchingCourses(currentTerm);
            }, 300);
        });
    </script>
</x-layouts.app>
