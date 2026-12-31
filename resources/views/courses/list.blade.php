<x-layouts.app title="Courses">
    <h1>Courses Catalog</h1>
    <a href="{{ route('courses.create') }}" class="btn">Add Course</a>

    <div class="field-group" style="margin-top: 16px;">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search courses by name..."
            autocomplete="off"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courseList as $courseItem)
                <tr>
                    <td>{{ $courseItem->id }}</td>
                    <td>{{ $courseItem->name }}</td>
                    <td>{{ $courseItem->duration }} weeks</td>
                    <td>Rs. {{ number_format($courseItem->fee, 2) }}</td>
                    <td>{{ $courseItem->difficulty }}</td>
                    <td>{{ $courseItem->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $courseItem) }}">View</a>
                        <a href="{{ route('courses.edit', $courseItem) }}" style="margin: 0 8px;">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $courseItem)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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

        function buildCourseRow(item) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const formattedFee = Number(item.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const activeLabel = item.is_active ? 'Yes' : 'No';

            return `
                <tr>
                    <td>${item.id}</td>
                    <td>${escapeCourseHtml(item.name)}</td>
                    <td>${item.duration} weeks</td>
                    <td>Rs. ${formattedFee}</td>
                    <td>${escapeCourseHtml(item.difficulty)}</td>
                    <td>${activeLabel}</td>
                    <td>
                        <a href="/courses/${item.id}">View</a>
                        <a href="/courses/${item.id}/edit" style="margin: 0 8px;">Edit</a>
                        <form action="/courses/${item.id}" method="POST" class="inline-action" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Delete</button>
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
                    courseTableBody.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courseTableBody.innerHTML = matchedRecords.map(buildCourseRow).join('');
            } catch (err) {
                if (err.name === 'AbortError') {
                    return;
                }
                courseTableBody.innerHTML = '<tr><td colspan="7" style="color: #dc2626;">Failed to load courses. Please check your connection and try again.</td></tr>';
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
