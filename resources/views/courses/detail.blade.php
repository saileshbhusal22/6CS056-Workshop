<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Course Details</h1>
                <p class="text-sm text-slate-500">Overview of course specifications and pricing.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('courses.edit', $courseRecord) }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Edit Course
                </a>
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100 text-slate-700 border border-slate-300 hover:bg-slate-200 transition">
                    Back to Courses
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Course ID</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">#{{ $courseRecord->id }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Course Name</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $courseRecord->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Duration</p>
                    <p class="mt-1 text-base text-slate-800">{{ $courseRecord->duration }} weeks</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Fee</p>
                    <p class="mt-1 text-base font-semibold text-indigo-700">Rs. {{ number_format($courseRecord->fee, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Difficulty</p>
                    <p class="mt-1 text-base text-slate-800">{{ $courseRecord->difficulty }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status</p>
                    <p class="mt-1 text-base text-slate-800">{{ $courseRecord->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Description</p>
                    <p class="mt-1 text-sm text-slate-700 leading-relaxed">{{ $courseRecord->description ?? 'No description provided.' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
