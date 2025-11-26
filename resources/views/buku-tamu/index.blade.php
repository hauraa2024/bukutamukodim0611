@extends('layouts.app')

@section('title', 'Buku Tamu - Dashboard')

@section('content')
<div class="container">
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-card-blue">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value" style="font-size: 2.5rem; font-weight: bold;">{{ $tamus->count() }}</div>
                <div class="stat-label" style="font-size: 0.9rem; opacity: 0.9;">Total Tamu</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-card-green">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-value" style="font-size: 2.5rem; font-weight: bold;">{{ $tamus->where('tanggal', \Carbon\Carbon::today())->count() }}</div>
                <div class="stat-label" style="font-size: 0.9rem; opacity: 0.9;">Hari Ini</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-card-purple">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value" style="font-size: 2rem; font-weight: bold;">{{ now()->format('H:i') }}</div>
                <div class="stat-label" style="font-size: 0.9rem; opacity: 0.9;">Waktu Sekarang</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-card-orange">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value" style="font-size: 2.5rem; font-weight: bold;">{{ \Carbon\Carbon::today()->day }}</div>
                <div class="stat-label" style="font-size: 0.9rem; opacity: 0.9;">Tanggal</div>
            </div>
        </div>
    </div>

    <!-- Form Tambah Tamu -->
    <div class="card mb-4">
        <div class="card-header bg-white border-bottom-2">
            <div class="page-header">
                <div class="page-header-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3 class="mb-0">Tambah Tamu Baru</h3>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('tamu.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-user text-primary"></i> Nama Tamu
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                            placeholder="Masukkan nama tamu" required value="{{ old('nama') }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-star text-primary"></i> Pangkat
                        </label>
                        <select name="pangkat" class="form-select @error('pangkat') is-invalid @enderror" required>
                            <option value="">-- Pilih Pangkat --</option>
                            @foreach($pangkats as $key => $value)
                                <option value="{{ $value }}" {{ old('pangkat') == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('pangkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt text-primary"></i> Koramil
                        </label>
                        <select name="koramil" class="form-select @error('koramil') is-invalid @enderror" required>
                            <option value="">-- Pilih Koramil --</option>
                            @foreach($koramils as $key => $value)
                                <option value="{{ $value }}" {{ old('koramil') == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('koramil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-briefcase text-primary"></i> Keperluan
                        </label>
                        <input type="text" name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" 
                            placeholder="Masukkan keperluan kunjungan" required value="{{ old('keperluan') }}">
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar text-primary"></i> Tanggal
                        </label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-clock text-primary"></i> Waktu
                        </label>
                        <input type="time" name="waktu" class="form-control @error('waktu') is-invalid @enderror" 
                            value="{{ old('waktu', now()->format('H:i')) }}" required>
                        @error('waktu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Tamu -->
    <div class="card">
        <div class="card-header bg-white border-bottom-2">
            <div class="page-header">
                <div class="page-header-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h3 class="mb-0">Daftar Tamu (Total: <strong>{{ $tamus->count() }}</strong>)</h3>
            </div>
        </div>
        <div class="card-body">
            @if ($tamus->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Pangkat</th>
                                <th>Koramil</th>
                                <th>Keperluan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tamus->sortByDesc('created_at') as $key => $tamu)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <i class="fas fa-user-circle text-primary"></i>
                                        <strong>{{ $tamu->nama }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-rank">{{ $tamu->pangkat }}</span>
                                    </td>
                                    <td>{{ $tamu->koramil }}</td>
                                    <td>{{ $tamu->keperluan }}</td>
                                    <td>
                                        <i class="fas fa-calendar text-success"></i>
                                        {{ \Carbon\Carbon::parse($tamu->tanggal)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <i class="fas fa-clock text-warning"></i>
                                        {{ \Carbon\Carbon::parse($tamu->waktu)->format('H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('tamu.edit', $tamu->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" class="d-inline" 
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i class="fas fa-inbox"></i>
                                            </div>
                                            <p class="mb-1"><strong>Tidak ada data tamu</strong></p>
                                            <p class="text-muted">Mulai dengan menambahkan data tamu baru di atas</p>
                                        </div>
                                    </td>
                                </tr>
                            @endempty
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <p class="mb-1"><strong>Tidak ada data tamu</strong></p>
                    <p class="text-muted">Mulai dengan menambahkan data tamu baru menggunakan form di atas</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    // Auto dismiss alerts
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
</script>
@endsection

    <!-- Form Tambah Tamu -->
    <div class="card mb-4">
        <div class="card-header bg-white border-bottom-2">
            <div class="page-header">
                <div class="page-header-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3 class="mb-0">Tambah Tamu Baru</h3>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('tamu.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-user text-primary"></i> Nama Tamu
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                            placeholder="Masukkan nama tamu" required value="{{ old('nama') }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-star text-primary"></i> Pangkat
                        </label>
                        <input type="text" name="pangkat" class="form-control @error('pangkat') is-invalid @enderror" 
                            placeholder="Masukkan pangkat" required value="{{ old('pangkat') }}">
                        @error('pangkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt text-primary"></i> Koramil
                        </label>
                        <select name="koramil" class="form-select @error('koramil') is-invalid @enderror" required>
                            <option value="">-- Pilih Koramil --</option>
                            <option value="Koramil 0607-01 Garut Kota" {{ old('koramil') == 'Koramil 0607-01 Garut Kota' ? 'selected' : '' }}>Koramil 0607-01 Garut Kota</option>
                            <option value="Koramil 0607-02 Tarogong Kidul" {{ old('koramil') == 'Koramil 0607-02 Tarogong Kidul' ? 'selected' : '' }}>Koramil 0607-02 Tarogong Kidul</option>
                            <option value="Koramil 0607-03 Tarogong Kaler" {{ old('koramil') == 'Koramil 0607-03 Tarogong Kaler' ? 'selected' : '' }}>Koramil 0607-03 Tarogong Kaler</option>
                            <option value="Koramil 0607-04 Karangpawitan" {{ old('koramil') == 'Koramil 0607-04 Karangpawitan' ? 'selected' : '' }}>Koramil 0607-04 Karangpawitan</option>
                            <!-- Add more koramil options as needed -->
                        </select>
                        @error('koramil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-briefcase text-primary"></i> Keperluan
                        </label>
                        <input type="text" name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" 
                            placeholder="Masukkan keperluan kunjungan" required value="{{ old('keperluan') }}">
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar text-primary"></i> Tanggal
                        </label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-clock text-primary"></i> Waktu
                        </label>
                        <input type="time" name="waktu" class="form-control @error('waktu') is-invalid @enderror" 
                            value="{{ old('waktu', now()->format('H:i')) }}" required>
                        @error('waktu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Tamu -->
    <div class="card">
        <div class="card-header bg-white border-bottom-2">
            <div class="page-header">
                <div class="page-header-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h3 class="mb-0">Daftar Tamu (Total: <strong>{{ $tamus->count() }}</strong>)</h3>
            </div>
        </div>
        <div class="card-body">
            @if ($tamus->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Pangkat</th>
                                <th>Koramil</th>
                                <th>Keperluan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tamus->sortByDesc('created_at') as $key => $tamu)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <i class="fas fa-user-circle text-primary"></i>
                                        <strong>{{ $tamu->nama }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{ $tamu->pangkat }}</span>
                                    </td>
                                    <td>{{ $tamu->koramil }}</td>
                                    <td>{{ $tamu->keperluan }}</td>
                                    <td>
                                        <i class="fas fa-calendar text-success"></i>
                                        {{ \Carbon\Carbon::parse($tamu->tanggal)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <i class="fas fa-clock text-warning"></i>
                                        {{ \Carbon\Carbon::parse($tamu->waktu)->format('H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('tamu.edit', $tamu->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" class="d-inline" 
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i class="fas fa-inbox"></i>
                                            </div>
                                            <p class="mb-1"><strong>Tidak ada data tamu</strong></p>
                                            <p class="text-muted">Mulai dengan menambahkan data tamu baru di atas</p>
                                        </div>
                                    </td>
                                </tr>
                            @endempty
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <p class="mb-1"><strong>Tidak ada data tamu</strong></p>
                    <p class="text-muted">Mulai dengan menambahkan data tamu baru menggunakan form di atas</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    // Auto dismiss alerts
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
</script>
@endsection
