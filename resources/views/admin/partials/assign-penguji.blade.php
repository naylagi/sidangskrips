<!-- Assign Penguji Tab -->
<div class="tab-pane fade" id="penguji">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row">
        <!-- Form Tambah Penguji Baru -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header" style="background:#A0522D; color:white;">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Akun Penguji</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.create.user') }}">
                        @csrf
                        <input type="hidden" name="role" value="penguji">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" required placeholder="Dr. Nama Penguji, M.Kom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" name="nip" required placeholder="Nomor Induk Pegawai">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required placeholder="nama@unfari.ac.id">
                            <small class="text-muted">Email ini digunakan untuk login</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required minlength="8" placeholder="Min. 8 karakter">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Penguji
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Penguji -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>Daftar Penguji</h5>
                </div>
                <div class="card-body p-0">
                    @php $pengujiList = \App\Models\User::where('role','penguji')->orderBy('name')->get(); @endphp
                    @forelse($pengujiList as $p)
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $p->name }}</div>
                            <small class="text-muted">{{ $p->email }}</small>
                        </div>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-warning" onclick="resetPassword({{ $p->id }}, '{{ $p->name }}')" title="Reset Password">
                                <i class="bi bi-key"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $p->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-3">Belum ada penguji</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Form Assign Penguji -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Assign Penguji ke Mahasiswa</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.assign.penguji') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pilih Mahasiswa</label>
                                <select class="form-select" name="mahasiswa_id" required>
                                    <option value="">Pilih Mahasiswa</option>
                                    @foreach(\App\Models\User::where('role','mahasiswa')->orderBy('name')->get() as $mhs)
                                        <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->nim }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Sidang</label>
                                <select class="form-select" name="jenis_sidang" id="jenisSidangSelect" required>
                                    <option value="">Pilih Jenis Sidang</option>
                                    <option value="kp">Kerja Praktik (KP) — 2 Penguji</option>
                                    <option value="proposal">Proposal — 3 Penguji</option>
                                    <option value="skripsi">Skripsi — 3 Penguji</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Penguji 1 <span class="text-danger">*</span></label>
                                <select class="form-select" name="penguji_1" id="sel_p1" onchange="filterPenguji()" required>
                                    <option value="">Pilih Penguji 1</option>
                                    @foreach($pengujiList as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Penguji 2 <span class="text-danger">*</span></label>
                                <select class="form-select" name="penguji_2" id="sel_p2" onchange="filterPenguji()" required>
                                    <option value="">Pilih Penguji 2</option>
                                    @foreach($pengujiList as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ketua Penguji <span class="text-muted small">(Proposal & Skripsi)</span></label>
                                <select class="form-select" name="penguji_3" id="penguji3Select" onchange="filterPenguji()">
                                    <option value="">Pilih Ketua Penguji</option>
                                    @foreach($pengujiList as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Assign Penguji
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Assignment -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Assignment</h5>
                </div>
                <div class="card-body">
                    @php
                        $assignments = \App\Models\PengujiAssignment::with(['mahasiswa','penguji'])
                            ->orderBy('created_at','desc')->get()
                            ->groupBy(fn($i) => $i->mahasiswa_id.'_'.$i->jenis_sidang);
                    @endphp
                    @if($assignments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Mahasiswa</th>
                                    <th>Jenis</th>
                                    <th>Penguji 1</th>
                                    <th>Penguji 2</th>
                                    <th>Ketua</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignments as $group)
                                @php
                                    $first = $group->first();
                                    $p1 = $group->where('posisi','penguji_1')->first();
                                    $p2 = $group->where('posisi','penguji_2')->first();
                                    $kt = $group->where('posisi','ketua_penguji')->first();
                                @endphp
                                <tr>
                                    <td><strong>{{ $first->mahasiswa->name }}</strong><br><small class="text-muted">{{ $first->mahasiswa->nim }}</small></td>
                                    <td><span class="badge bg-info">{{ strtoupper($first->jenis_sidang) }}</span></td>
                                    <td>{{ $p1?->penguji->name ?? '-' }}</td>
                                    <td>{{ $p2?->penguji->name ?? '-' }}</td>
                                    <td>{{ $kt?->penguji->name ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-person-x fs-1"></i>
                        <p class="mt-2">Belum ada penguji yang di-assign</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Semua opsi penguji
const allPenguji = [
    @foreach($pengujiList as $p)
    { id: '{{ $p->id }}', name: '{{ addslashes($p->name) }}' },
    @endforeach
];

function filterPenguji() {
    const v1 = document.getElementById('sel_p1').value;
    const v2 = document.getElementById('sel_p2').value;
    const v3 = document.getElementById('penguji3Select').value;

    updateSelect('sel_p1', [v2, v3], v1);
    updateSelect('sel_p2', [v1, v3], v2);
    updateSelect('penguji3Select', [v1, v2], v3);
}

function updateSelect(selId, excludeVals, currentVal) {
    const sel = document.getElementById(selId);
    const isRequired = sel.hasAttribute('required');
    sel.innerHTML = '<option value="">' + (selId === 'penguji3Select' ? 'Pilih Ketua Penguji' : 'Pilih ' + (selId === 'sel_p1' ? 'Penguji 1' : 'Penguji 2')) + '</option>';
    allPenguji.forEach(p => {
        if (!excludeVals.includes(p.id)) {
            const opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = p.name;
            if (p.id === currentVal) opt.selected = true;
            sel.appendChild(opt);
        }
    });
}

document.getElementById('jenisSidangSelect')?.addEventListener('change', function() {
    const p3 = document.getElementById('penguji3Select');
    if (this.value === 'kp') {
        p3.removeAttribute('required');
        p3.value = '';
        p3.disabled = true;
    } else {
        p3.setAttribute('required', 'required');
        p3.disabled = false;
    }
    filterPenguji();
});
</script>
