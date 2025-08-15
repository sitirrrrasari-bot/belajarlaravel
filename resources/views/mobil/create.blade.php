@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Data Mobil</h3>
    
    <a href="{{ route('mobil.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('mobil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- ID --}}
                    <div class="form-group mb-3">
                        <label for="id">ID</label>
                        <input type="text" name="id" id="id" class="form-control" value="{{ old('id') }}">
                        @error('id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Merek --}}
                    <div class="form-group mb-3">
                        <label for="merek">Merek</label>
                        <input type="text" name="merek" id="merek" class="form-control" value="{{ old('merek') }}">
                        @error('merek')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tipe --}}
                    <div class="form-group mb-3">
                        <label for="tipe">Tipe</label>
                        <input type="text" name="tipe" id="tipe" class="form-control" value="{{ old('tipe') }}">
                        @error('tipe')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Warna --}}
                    <div class="form-group mb-3">
                        <label for="warna">Warna</label>
                        <input type="text" name="warna" id="warna" class="form-control" value="{{ old('warna') }}">
                        @error('warna')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Jumlah Roda --}}
                    <div class="form-group mb-3">
                        <label for="jumlah_roda">Jumlah Roda</label>
                        <input type="number" name="jumlah_roda" id="jumlah_roda" class="form-control" value="{{ old('jumlah_roda') }}">
                        @error('jumlah_roda')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nomor Mesin --}}
                    <div class="form-group mb-3">
                        <label for="nomor_mesin">Nomor Mesin</label>
                        <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control" value="{{ old('nomor_mesin') }}">
                        @error('nomor_mesin')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gambar --}}
                    <div class="form-group mb-3">
                        <label for="gambar">Gambar</label>
                        <input type="file" name="gambar" id="gambar" class="form-control">
                        @error('gambar')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
