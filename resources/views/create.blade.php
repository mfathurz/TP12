@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Tambah Karyawan Baru</h5>
                </div>
                <div class="card-body">
                    <form action="/tambah" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Ex: Budi Santoso" value="{{ old('nama') }}">
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="posisi" class="form-label">Posisi / Jabatan</label>
                            <select id="posisi" name="posisi"
                                    class="form-select @error('posisi') is-invalid @enderror">
                                <option value="" selected disabled>Pilih Posisi</option>
                                @foreach (['Project Manager', 'Software Engineer', 'UI/UX Designer', 'Data Analyst', 'QA Engineer', 'DevOps Engineer'] as $p)
                                    <option value="{{ $p }}" {{ old('posisi') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            @error('posisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="gaji" class="form-label">Gaji (IDR)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="gaji" name="gaji"
                                       class="form-control @error('gaji') is-invalid @enderror"
                                       placeholder="Ex: 5000000" value="{{ old('gaji') }}">
                                @error('gaji')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/" class="btn btn-secondary btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
