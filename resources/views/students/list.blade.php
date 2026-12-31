<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Students Directory</h1>
            <p class="mt-1 text-sm text-slate-500">Search and browse enrolled students with live server-side pagination.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-xs">
            + Add Student
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/70">
            <label for="student-search" class="block text-sm font-medium text-slate-700 mb-1.5">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students by name, email, or phone..."
                autocomplete="off"
                class="block w-full md:max-w-md rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto" id="student-table-scroll">
            <table class="w-full min-w-[640px] text-left border-collapse">
                <thead class="bg-slate-100 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-200 text-sm">
                    {{-- Students are dynamically populated using the Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="px-4 py-3.5 border-t border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
            <button type="button" id="student-previous"
                    class="px-3.5 py-1.5 rounded-lg text-sm font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 disabled:opacity-45 disabled:cursor-not-allowed transition cursor-pointer"
                    disabled>
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-slate-600">Page 1 of 1</span>
            <button type="button" id="student-next"
                    class="px-3.5 py-1.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-45 disabled:cursor-not-allowed transition cursor-pointer"
                    disabled>
                Next
            </button>
        </div>
    </div>

    <script>
        let activeStudentPage = 1;
        let totalStudentPages = 1;
        let studentDebounceTimer = null;
        let activeStudentAbort = null;

        const studentSearchBox = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const prevPageBtn = document.querySelector('#student-previous');
        const nextPageBtn = document.querySelector('#student-next');
        const pageIndicator = document.querySelector('#student-page');

        function escapeStudentHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderStudentRows(payload) {
            if (!payload.students || payload.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No students found.</td></tr>';
            }

            return payload.students.map((record) => `
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${record.id}</td>
                    <td class="px-4 py-3 font-medium text-slate-900 whitespace-nowrap">${escapeStudentHtml(record.name)}</td>
                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${escapeStudentHtml(record.email)}</td>
                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${escapeStudentHtml(record.phone)}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                        <a href="/students/${record.id}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                        <a href="/students/${record.id}/edit" class="text-amber-600 hover:text-amber-900 font-medium">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function syncPaginationControls(currentPage, lastPage) {
            prevPageBtn.disabled = currentPage <= 1;
            nextPageBtn.disabled = currentPage >= lastPage;
            pageIndicator.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function fetchStudentsPage(targetPage = 1) {
            if (activeStudentAbort) {
                activeStudentAbort.abort();
            }
            activeStudentAbort = new AbortController();

            const keyword = studentSearchBox.value.trim();
            const queryParams = new URLSearchParams();
            if (keyword !== '') {
                queryParams.set('search', keyword);
            }
            queryParams.set('page', String(targetPage));

            const endpointUrl = `/students/data?${queryParams.toString()}`;

            try {
                const response = await fetch(endpointUrl, {
                    headers: { Accept: 'application/json' },
                    signal: activeStudentAbort.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const payload = await response.json();
                studentTableBody.innerHTML = renderStudentRows(payload);

                activeStudentPage = payload.current_page;
                totalStudentPages = payload.last_page;
                syncPaginationControls(activeStudentPage, totalStudentPages);
            } catch (err) {
                if (err.name === 'AbortError') {
                    return;
                }
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-rose-600 font-medium">Failed to load students. Please check your connection and try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchStudentsPage(1);
        });

        nextPageBtn.addEventListener('click', () => {
            if (activeStudentPage < totalStudentPages) {
                fetchStudentsPage(activeStudentPage + 1);
            }
        });

        prevPageBtn.addEventListener('click', () => {
            if (activeStudentPage > 1) {
                fetchStudentsPage(activeStudentPage - 1);
            }
        });

        studentSearchBox.addEventListener('input', () => {
            clearTimeout(studentDebounceTimer);
            studentDebounceTimer = setTimeout(() => {
                fetchStudentsPage(1);
            }, 300);
        });
    </script>
</x-layouts.app>
