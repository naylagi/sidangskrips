<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPESMA - UNFARI</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logounfari.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #D2B48C 0%, #DEB887 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }
        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #A0522D;
            box-shadow: 0 0 0 0.2rem rgba(160, 82, 45, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
        }
        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card">
                    <div class="login-header">
                        <img src="{{ asset('assets/logounfari.png') }}" alt="Logo UNFARI" style="width: 80px; height: 80px; margin-bottom: 1rem;">
                        <h1>SIPESMA</h1>
                        <p>Sistem Pendaftaran Sidang Mahasiswa</p>
                    </div>
                    
                    <div class="p-4">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="role" class="form-label">Login sebagai</label>
                                <select class="form-select" id="role" name="role" required onchange="changeFields(this.value)">
                                    <option value="">Pilih Role</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="admin">Admin</option>
                                    <option value="penguji">Penguji Sidang</option>
                                    <option value="panitia">Panitia Sidang</option>
                                </select>
                            </div>
                            
                            <div id="loginFields" style="display: none;">
                                <!-- Mahasiswa -->
                                <div id="mahasiswaFields" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" class="form-control" id="nim_mahasiswa">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password_mahasiswa">
                                            <i class="bi bi-eye position-absolute" id="togglePassword_mahasiswa" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password_mahasiswa')"></i>
                                        </div>
                                    </div>
                                    <div class="mb-3 text-end">
                                        <a href="#" onclick="document.getElementById('signupModal').style.display='flex'" class="text-decoration-none" style="color:#A0522D; font-size:0.9rem;">Belum punya akun? <strong>Daftar di sini</strong></a>
                                    </div>
                                </div>
                                
                                <!-- Admin -->
                                <div id="adminFields" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email_admin">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password_admin">
                                            <i class="bi bi-eye position-absolute" id="togglePassword_admin" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password_admin')"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Penguji -->
                                <div id="pengujiFields" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email_penguji">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password_penguji">
                                            <i class="bi bi-eye position-absolute" id="togglePassword_penguji" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password_penguji')"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Panitia -->
                                <div id="panitiaFields" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email_panitia">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password_panitia">
                                            <i class="bi bi-eye position-absolute" id="togglePassword_panitia" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password_panitia')"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                            
                            <button type="submit" class="btn btn-login w-100" id="loginBtn" style="display: none;">
                                LOGIN
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                Universitas Al-ghifari
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Signup Mahasiswa -->
    <div id="signupModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:20px; width:100%; max-width:480px; max-height:90vh; overflow-y:auto; margin:1rem;">
            <div style="background:linear-gradient(135deg,#A0522D,#8B4513); color:white; padding:1.5rem 2rem; border-radius:20px 20px 0 0; display:flex; justify-content:space-between; align-items:center;">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Daftar Akun Mahasiswa</h5>
                <button onclick="document.getElementById('signupModal').style.display='none'" style="background:none;border:none;color:white;font-size:1.5rem;cursor:pointer;">&times;</button>
            </div>
            <div class="p-4">
                @if(session('signup_success'))
                    <div class="alert alert-success">{{ session('signup_success') }}</div>
                @endif
                @if(session('signup_error'))
                    <div class="alert alert-danger">{{ session('signup_error') }}</div>
                @endif
                <form method="POST" action="{{ route('mahasiswa.signup') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-control" name="nim" required placeholder="Contoh: 2021001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" required placeholder="Nama sesuai KTP">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required placeholder="email@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <select class="form-select" name="prodi" required>
                            <option value="">Pilih Prodi</option>
                            <option value="IF">Teknik Informatika (IF)</option>
                            <option value="SI">Sistem Informasi (SI)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control" name="password" id="signup_password" required minlength="8" placeholder="Minimal 8 karakter">
                            <i class="bi bi-eye position-absolute" style="right:15px; top:50%; transform:translateY(-50%); cursor:pointer;" onclick="toggleSignupPw('signup_password', this)"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control" name="password_confirmation" id="signup_password_confirmation" required placeholder="Ulangi password">
                            <i class="bi bi-eye position-absolute" style="right:15px; top:50%; transform:translateY(-50%); cursor:pointer;" onclick="toggleSignupPw('signup_password_confirmation', this)"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-login w-100">DAFTAR</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        @if(session('signup_error') || $errors->has('nim') || $errors->has('name') || $errors->has('email') || $errors->has('prodi') || $errors->has('password'))
        document.getElementById('signupModal').style.display = 'flex';
        @endif

        function toggleSignupPw(fieldId, icon) {
            const f = document.getElementById(fieldId);
            f.type = f.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        }

        function togglePassword(fieldId) {
            const password = document.getElementById(fieldId);
            const icon = document.getElementById('togglePassword_' + fieldId.split('_')[1]);
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        }
        
        function changeFields(role) {
            const loginFields = document.getElementById('loginFields');
            const loginBtn = document.getElementById('loginBtn');
            const mahasiswaFields = document.getElementById('mahasiswaFields');
            const adminFields = document.getElementById('adminFields');
            const pengujiFields = document.getElementById('pengujiFields');
            const panitiaFields = document.getElementById('panitiaFields');
            
            // Hide all
            mahasiswaFields.style.display = 'none';
            adminFields.style.display = 'none';
            pengujiFields.style.display = 'none';
            panitiaFields.style.display = 'none';
            
            // Clear all inputs and remove name attributes (hanya di form login)
            document.querySelectorAll('#loginFields input, #loginFields select').forEach(input => {
                input.value = '';
                input.removeAttribute('required');
                input.removeAttribute('name');
            });
            
            if (role) {
                loginFields.style.display = 'block';
                loginBtn.style.display = 'block';
                document.getElementById(role + 'Fields').style.display = 'block';
                
                // Set required attributes and name attributes based on role
                if (role === 'mahasiswa') {
                    document.getElementById('nim_mahasiswa').setAttribute('required', 'required');
                    document.getElementById('nim_mahasiswa').setAttribute('name', 'nim');
                    document.getElementById('password_mahasiswa').setAttribute('required', 'required');
                    document.getElementById('password_mahasiswa').setAttribute('name', 'password');
                } else if (role === 'admin') {
                    document.getElementById('email_admin').setAttribute('required', 'required');
                    document.getElementById('email_admin').setAttribute('name', 'email');
                    document.getElementById('password_admin').setAttribute('required', 'required');
                    document.getElementById('password_admin').setAttribute('name', 'password');
                } else if (role === 'penguji') {
                    document.getElementById('email_penguji').setAttribute('required', 'required');
                    document.getElementById('email_penguji').setAttribute('name', 'email');
                    document.getElementById('password_penguji').setAttribute('required', 'required');
                    document.getElementById('password_penguji').setAttribute('name', 'password');
                } else if (role === 'panitia') {
                    document.getElementById('email_panitia').setAttribute('required', 'required');
                    document.getElementById('email_panitia').setAttribute('name', 'email');
                    document.getElementById('password_panitia').setAttribute('required', 'required');
                    document.getElementById('password_panitia').setAttribute('name', 'password');
                }
            } else {
                loginFields.style.display = 'none';
                loginBtn.style.display = 'none';
            }
        }
    </script>

</body>
</html>
