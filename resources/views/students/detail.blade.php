<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Student Profile</h1>
                <p class="text-sm text-slate-500">Detailed record for enrolled student.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('students.edit', $studentRecord) }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Edit Student
                </a>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100 text-slate-700 border border-slate-300 hover:bg-slate-200 transition">
                    Back to Students
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Student ID</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">#{{ $studentRecord->id }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Full Name</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $studentRecord->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email Address</p>
                    <p class="mt-1 text-base text-slate-800">{{ $studentRecord->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact Number</p>
                    <p class="mt-1 text-base text-slate-800">{{ $studentRecord->phone }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date of Birth</p>
                    <p class="mt-1 text-base text-slate-800">{{ $studentRecord->date_of_birth?->format('d M Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Age</p>
                    <p class="mt-1 text-base font-semibold text-indigo-700">{{ $studentRecord->age ?? 'Not available' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Address</p>
                    <p class="mt-1 text-sm text-slate-700">{{ $studentRecord->address ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
