@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Mobil</h3>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-body">
                <form action="{{ route('mobil.update', $mobil->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- ID (read-only, tidak diubah) --}}
                    <div class="mb-3">
                        <label for="id" class="form-label">ID Mobil</label>
                        <input type="text" name="id" id="id" value="{{ $mobil->id }}" class="form-control" readonly>
                    </div>

                    {{-- Merek --}}
                    <div class="mb-3">
                        <label for="merek" class="form-label">Merek</label>
                        <input required type="text" name="merek" id="merek"
                               value="{{ old('merek', $mobil->merek) }}"
                               class="form-control">
                        @error('merek') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tipe --}}
                    <div class="mb-3">
                        <label for="tipe" class="form-label">Tipe</label>
                        <input required type="text" name="tipe" id="tipe"
                               value="{{ old('tipe', $mobil->tipe) }}"
                               class="form-control">
                        @error('tipe') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Warna --}}
                    <div class="mb-3">
                        <label for="warna" class="form-label">Warna</label>
                        <input required type="text" name="warna" id="warna"
                               value="{{ old('warna', $mobil->warna) }}"
                               class="form-control">
                        @error('warna') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Jumlah Roda --}}
                    <div class="mb-3">
                        <label for="jumlah_roda" class="form-label">Jumlah Roda</label>
                        <input required type="number" name="jumlah_roda" id="jumlah_roda"
                               value="{{ old('jumlah_roda', $mobil->jumlah_roda) }}"
                               class="form-control">
                        @error('jumlah_roda') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Nomor Mesin --}}
                    <div class="mb-3">
                        <label for="nomor_mesin" class="form-label">Nomor Mesin</label>
                        <input required type="text" name="nomor_mesin" id="nomor_mesin"
                               value="{{ old('nomor_mesin', $mobil->nomor_mesin) }}"
                               class="form-control">
                        @error('nomor_mesin') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Mobil</label>
                        <input type="file" name="gambar" id="gambar" class="form-control">
                        @error('gambar') <span class="text-danger">{{ $message }}</span> @enderror
                        @if ($mobil->gambar)
                            <div class="mt-2">
                                <p>Gambar Lama:</p>
                                <img src="{{ asset('uploads/mobil/' . $mobil->gambar) }}" alt="Gambar Mobil" width="150">
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('mobil.index') }}" class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
