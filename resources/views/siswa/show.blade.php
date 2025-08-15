@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Siswa</h3>

    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">NIS</th>
            <td>{{ $siswa->nis }}</td>
        </tr>
        <tr>
            <th>Nama Siswa</th>
            <td>{{ $siswa->nama }}</td>
        </tr>
        <tr>
            <th>Umur</th>
            <td>{{ $siswa->umur }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td>
                {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
            </td>
        </tr>
        <tr>
            <th>Tempat, Tanggal Lahir</th>
            <td>
                {{ $siswa->tempat_lahir }},
                {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->isoFormat('D MMMM YYYY') }}
            </td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $siswa->alamat }}</td>
        </tr>
        <tr>
            <th>Nomor Telepon</th>
            <td>{{ $siswa->no_telp }}</td>
        </tr>
        <tr>
            <th>Dibuat pada</th>
            <td>{{ \Carbon\Carbon::parse($siswa->created_at)->isoFormat('DD/MM/YYYY HH:mm') }}</td>
        </tr>
        <tr>
            <th>Diperbaharui pada</th>
            <td>{{ \Carbon\Carbon::parse($siswa->updated_at)->isoFormat('DD/MM/YYYY HH:mm') }}</td>
        </tr>
    </table>

    <div class="mt-3">
        <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>

        <a href="javascript:void(0);" onclick="handleDelete('{{ $siswa->id }}')" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i> Hapus
        </a>
    </div>

    {{-- Form hapus --}}
    <form id="form-delete" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@push('styles')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@push('script')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function handleDelete(id) {
        Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.getElementById('form-delete');
                form.setAttribute('action', '{{ route("siswa.destroy", ":id") }}'.replace(':id', id));
                form.submit();
            }
        });
    }
</script>
@endpush
