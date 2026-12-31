<x-layouts.app title="Add Course">
    <div class="w-full max-w-2xl mx-auto">
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Add New Course</h1>
            <p class="mt-1 text-sm text-slate-500">Enter the details below to publish a new training course.</p>

            <form action="{{ route('courses.store') }}" method="POST" class="mt-6 space-y-6">
                @csrf

                <x-courses.form :courseRecord="new \App\Models\Course(['is_active' => true])" />

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition cursor-pointer">
                        Save Course
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-slate-100 text-slate-700 border border-slate-300 hover:bg-slate-200 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
