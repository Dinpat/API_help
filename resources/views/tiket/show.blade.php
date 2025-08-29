<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Tiket: ') . $tiket->judul }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <strong>Pelapor:</strong> {{ $tiket->user->name }}
                </div>
                <div class="mb-4">
                    <strong>Deskripsi:</strong>
                    <p class="mt-2 p-3 bg-light rounded">{{ $tiket->deskripsi }}</p>
                </div>
                <div class="mb-4">
                    <strong>Status:</strong>
                    @if ($tiket->status == 'Baru')
                        <span class="badge bg-primary">{{ $tiket->status }}</span>
                    @elseif ($tiket->status == 'Dikerjakan')
                        <span class="badge bg-warning">{{ $tiket->status }}</span>
                    @else
                        <span class="badge bg-success">{{ $tiket->status }}</span>
                    @endif
                </div>

                {{-- Form update status hanya untuk tim IT --}}
                @if (Auth::user()->role == 'it')
                <hr class="my-4">
                <h4>Update Status Tiket</h4>
                <form action="{{ route('tiket.update', $tiket->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="input-group">
                        <select name="status" class="form-select">
                            <option value="Baru" {{ $tiket->status == 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Dikerjakan" {{ $tiket->status == 'Dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                            <option value="Selesai" {{ $tiket->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
                @endif
                
                <a href="{{ route('tiket.index') }}" class="btn btn-secondary mt-4">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</x-app-layout>