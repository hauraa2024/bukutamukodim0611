@extends('layouts.app')

@section('title', 'Edit Tamu')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white border-bottom-2">
                    <div class="page-header">
                        <div class="page-header-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h3 class="mb-0">Edit Data Tamu</h3>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('tamu.update', $tamu->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user text-primary"></i> Nama Tamu
                            </label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                                value="{{ old('nama', $tamu->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-star text-primary"></i> Pangkat
                            </label>
                            <select name="pangkat" class="form-select @error('pangkat') is-invalid @enderror" required>
                                <option value="">-- Pilih Pangkat --</option>
                                @foreach($pangkats as $key => $value)
                                    <option value="{{ $value }}" {{ old('pangkat', $tamu->pangkat) == $value ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pangkat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt text-primary"></i> Koramil
                            </label>
                            <select name="koramil" class="form-select @error('koramil') is-invalid @enderror" required>
                                <option value="">-- Pilih Koramil --</option>
                                @foreach($koramils as $key => $value)
                                    <option value="{{ $value }}" {{ old('koramil', $tamu->koramil) == $value ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('koramil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-briefcase text-primary"></i> Keperluan
                            </label>
                            <input type="text" name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" 
                                value="{{ old('keperluan', $tamu->keperluan) }}" required>
                            @error('keperluan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar text-primary"></i> Tanggal
                                </label>
                                <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                                    value="{{ old('tanggal', $tamu->tanggal->format('Y-m-d')) }}" required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-clock text-primary"></i> Waktu
                                </label>
                                <input type="time" name="waktu" class="form-control @error('waktu') is-invalid @enderror" 
                                    value="{{ old('waktu', $tamu->waktu->format('H:i')) }}" required>
                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('tamu.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
