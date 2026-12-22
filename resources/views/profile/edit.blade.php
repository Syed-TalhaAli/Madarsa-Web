<x-admin-layout
    title="Profile"
    headerTitle="Account Profile"
    headerSubtitle="Update your profile information, password, and account security">

    <x-slot name="headerActions">
        <a href="{{ route('dashboard') }}" class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-700">
            &larr; Dashboard
        </a>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        <div class="neu-card p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="neu-card p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="neu-card p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-admin-layout>