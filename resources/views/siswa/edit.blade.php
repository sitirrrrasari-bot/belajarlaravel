@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Siswa</h3>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- NIS --}}
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input 
                type="text" 
                name="nis" 
                id="nis" 
                class="form-control @error('nis') is-invalid @enderror"
                value="{{ old('nis', $siswa->nis) }}" 
                required
            >
            @error('nis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama --}}
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Siswa</label>
            <input 
                type="text" 
                name="nama" 
                id="nama" 
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $siswa->nama) }}" 
                required
            >
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Umur --}}
        <div class="mb-3">
            <label for="umur" class="form-label">Umur</label>
            <input 
                type="number" 
                name="umur" 
                id="umur" 
                class="form-control @error('umur') is-invalid @enderror"
                value="{{ old('umur', $siswa->umur) }}" 
                required
            >
            @error('umur')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Jenis Kelamin --}}
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>
            <div class="form-check form-check-inline">
                <input 
                    type="radio" 
                    name="jenis_kelamin" 
                    id="jk_l" 
                    value="L" 
                    class="form-check-input"
                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'checked' : '' }}
                >
                <label for="jk_l" class="form-check-label">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input 
                    type="radio" 
                    name="jenis_kelamin" 
                    id="jk_p" 
                    value="P" 
                    class="form-check-input"
                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'checked' : '' }}
                >
                <label for="jk_p" class="form-check-label">Perempuan</label>
            </div>
            @error('jenis_kelamin')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tempat Lahir --}}
        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input 
                type="text" 
                name="tempat_lahir" 
                id="tempat_lahir" 
                class="form-control @error('tempat_lahir') is-invalid @enderror"
                value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" 
                required
            >
            @error('tempat_lahir')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tanggal Lahir --}}
        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input 
                type="date" 
                name="tanggal_lahir" 
                id="tanggal_lahir" 
                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" 
                required
            >
            @error('tanggal_lahir')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea 
                name="alamat" 
                id="alamat" 
                class="form-control @error('alamat') is-invalid @enderror" 
                rows="3" 
                required
            >{{ old('alamat', $siswa->alamat) }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nomor Telepon --}}
        <div class="mb-3">
            <label for="no_telp" class="form-label">Nomor Telepon</label>
            <input 
                type="text" 
                name="no_telp" 
                id="no_telp" 
                class="form-control @error('no_telp') is-invalid @enderror"
                value="{{ old('no_telp', $siswa->no_telp) }}"
            >
            @error('no_telp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
