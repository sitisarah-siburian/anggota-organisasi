@extends('anggota.layout')

@section('content')
<div class="card shadow-sm border-0 col-md-8 mx-auto">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Anggota Baru</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('anggota.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode Anggota / NIM</label>
                <input type="text" name="nim_kode" class="form-control" placeholder="Contoh: ORG-001" value="{{ old('nim_kode') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Divisi</label>
                    <select name="divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <option value="Inti / BPH">Inti / BPH</option>
                        <option value="Humas & Publikasi">Humas & Publikasi</option>
                        <option value="Acara & Kegiatan">Acara & Kegiatan</option>
                        <option value="Kominfo / Media">Kominfo / Media</option>
                        <option value="Logistik & Perlengkapan">Logistik & Perlengkapan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Ketua, Sekretaris, Anggota" value="{{ old('jabatan') }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
