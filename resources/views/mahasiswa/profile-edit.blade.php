<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - SIPESMA</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logounfari.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #fff 0%, #ebd7b4 100%); min-height: 100vh; }
        .profile-photo { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #A0522D; }
        .btn-primary { background: #A0522D; border: none; }
        .btn-primary:hover { background: #8B4513; }
        .section-title { color: #8B4513; border-bottom: 2px solid #D2B48C; padding-bottom: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #6c4838;">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-mortarboard me-2"></i>SIPESMA</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('logout') }}">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if(session('success'))
                    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header" style="background: #A0522D; color: white;">
                        <h4 class="mb-0"><i class="bi bi-person-gear me-2"></i>Edit Profil Mahasiswa</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('mahasiswa.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Foto -->
                            <div class="text-center mb-4">
                                @if(Auth::user()->photo)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="profile-photo mb-2" alt="Foto">
                                @else
                                    <div class="profile-photo d-inline-flex align-items-center justify-content-center bg-light mb-2">
                                        <i class="bi bi-person-circle" style="font-size:60px; color:#A0522D;"></i>
                                    </div>
                                @endif
                                <div>
                                    <input type="file" class="form-control" name="photo" accept="image/*">
                                    <small class="text-muted">JPG/PNG, maks 2MB</small>
                                </div>
                            </div>

                            <!-- Data Pribadi -->
                            <h6 class="section-title"><i class="bi bi-person me-2"></i>Data Pribadi</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIM <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nim" value="{{ old('nim', Auth::user()->nim) }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', Auth::user()->tempat_lahir) }}" placeholder="Contoh: Bandung">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tanggal_lahir" value="{{ old('tanggal_lahir', Auth::user()->tanggal_lahir) }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="prodi" required>
                                        <option value="IF" {{ Auth::user()->prodi == 'IF' ? 'selected' : '' }}>Teknik Informatika (IF)</option>
                                        <option value="SI" {{ Auth::user()->prodi == 'SI' ? 'selected' : '' }}>Sistem Informasi (SI)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenjang Pendidikan</label>
                                    <select class="form-select" name="jenjang">
                                        <option value="">Pilih Jenjang</option>
                                        <option value="D3" {{ Auth::user()->jenjang == 'D3' ? 'selected' : '' }}>D3</option>
                                        <option value="D4" {{ Auth::user()->jenjang == 'D4' ? 'selected' : '' }}>D4</option>
                                        <option value="S1" {{ Auth::user()->jenjang == 'S1' ? 'selected' : '' }}>S1</option>
                                        <option value="S2" {{ Auth::user()->jenjang == 'S2' ? 'selected' : '' }}>S2</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kontak -->
                            <h6 class="section-title mt-2"><i class="bi bi-envelope me-2"></i>Kontak</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No HP</label>
                                    <input type="text" class="form-control" name="no_hp" value="{{ old('no_hp', Auth::user()->no_hp) }}">
                                </div>
                            </div>

                            <!-- Ganti Password -->
                            <h6 class="section-title mt-2"><i class="bi bi-key me-2"></i>Ganti Password</h6>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Password Lama</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="current_password" name="current_password">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePw('current_password')"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <small class="text-muted">Kosongkan jika tidak ganti</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password" name="new_password">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePw('new_password')"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePw('new_password_confirmation')"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Simpan Profil</button>
                                <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePw(id) {
            const f = document.getElementById(id);
            f.type = f.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
