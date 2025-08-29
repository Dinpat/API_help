<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Tiket Aduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('tiket.create') }}" class="btn btn-primary mb-4">Buat Tiket Baru</a>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tikets as $key => $tiket)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $tiket->judul }}</td>
                                <td>
                                    @if ($tiket->status == 'Baru')
                                        <span class="badge bg-primary">{{ $tiket->status }}</span>
                                    @elseif ($tiket->status == 'Dikerjakan')
                                        <span class="badge bg-warning">{{ $tiket->status }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $tiket->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $tiket->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <a href="{{ route('tiket.show', $tiket->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>