<x-app-layout :title="'Edit Pengaturan Sistem'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Pengaturan Sistem') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @include('system_settings.form', ['setting' => $setting])
        </div>
    </div>
</x-app-layout>
