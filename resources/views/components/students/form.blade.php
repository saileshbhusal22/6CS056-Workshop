@props(['studentRecord'])

<div class="space-y-4">
    <x-form-input name="name" label="Full Name" :value="$studentRecord->name" />
    <x-form-input name="email" label="Email Address" type="email" :value="$studentRecord->email" />
    <x-form-input name="phone" label="Contact Number" :value="$studentRecord->phone" />
    <x-form-textarea name="address" label="Address" rows="3" :value="$studentRecord->address" />
    <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$studentRecord->date_of_birth?->format('Y-m-d')" />
</div>
