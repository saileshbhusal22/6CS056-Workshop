@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-lg border px-4 py-3 text-sm font-medium {{ $type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' }}">
        {{ session($type) }}
    </div>
@endif
