<x-layouts.app title="Students">
    <h1>Students Directory</h1>
    <a href="{{ route('students.create') }}" class="btn">Add Student</a>

    <div class="field-group" style="margin-top: 16px;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students by name, email, or phone..."
            autocomplete="off"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students are dynamically populated using the Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 16px; display: flex; align-items: center; gap: 12px;">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1 of 1</span>
        <button type="button" id="student-next" class="btn" disabled>Next</button>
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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return payload.students.map((record) => `
                <tr>
                    <td>${record.id}</td>
                    <td>${escapeStudentHtml(record.name)}</td>
                    <td>${escapeStudentHtml(record.email)}</td>
                    <td>${escapeStudentHtml(record.phone)}</td>
                    <td>
                        <a href="/students/${record.id}">View</a>
                        <a href="/students/${record.id}/edit" style="margin-left: 8px;">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function syncPaginationControls(currentPage, lastPage) {
            prevPageBtn.disabled = currentPage <= 1;
            nextPageBtn.disabled = currentPage >= lastPage;
            prevPageBtn.style.opacity = prevPageBtn.disabled ? '0.5' : '1';
            nextPageBtn.style.opacity = nextPageBtn.disabled ? '0.5' : '1';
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
                studentTableBody.innerHTML = '<tr><td colspan="5" style="color: #dc2626;">Failed to load students. Please check your connection and try again.</td></tr>';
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
