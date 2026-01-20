<form action="{{ isset($setting) ? route('system-settings.store') : route('system-settings.store') }}" method="POST">
    @csrf
    {{-- Gunakan sama persis input di index.blade.php --}}
    {{-- ... copy semua input fields dari index.blade.php --}}
    <div class="mt-6">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            {{ isset($setting) ? 'Update Pengaturan' : 'Simpan Pengaturan' }}
        </button>
    </div>
</form>
