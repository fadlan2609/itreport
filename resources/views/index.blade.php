@extends('layouts.app')

@section('content')
<!-- Header -->
<div class="header">
    <div class="logo-area">
        <img src="{{ asset('images/photo1.png') }}" alt="Logo BPRS" class="logo-img" onerror="this.src='https://placehold.co/55x55?text=BPRS'">
        <div class="logo-info">
            <h2>BPRS Amanah Bangsa</h2>
            <p>IT Division</p>
        </div>
    </div>
    <div class="header-title">
        <h1>Laporan Pekerjaan & Permasalahan IT</h1>
        <div class="stats">
            <span class="stat"><i class="fas fa-check-circle"></i> <span id="statSelesai">{{ $stats['completed'] }}</span> Selesai</span>
            <span class="stat"><i class="fas fa-spinner"></i> <span id="statProgress">{{ $stats['progress'] }}</span> Proses</span>
            <span class="stat"><i class="fas fa-clock"></i> <span id="statPending">{{ $stats['pending'] }}</span> Pending</span>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs">
    <button class="tab-btn active" data-tab="staff"><i class="fas fa-user-tie"></i> Staff IT</button>
    <button class="tab-btn" data-tab="asmen"><i class="fas fa-chalkboard-user"></i> Asisten Manager IT</button>
    <button class="tab-btn" data-tab="laporan"><i class="fas fa-table-list"></i> Data Laporan</button>
    <button class="tab-btn" data-tab="review"><i class="fas fa-eye"></i> Review Laporan</button>
</div>

<!-- Form Staff IT -->
<div id="tab-staff" class="tab-content active">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-user-tie"></i>
            <h3>Form Laporan Staff IT</h3>
            <span class="badge">Staff</span>
        </div>
        <form id="staffForm">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Tanggal</label>
                    <input type="date" id="staffTanggal" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Hari</label>
                    <input type="text" id="staffHari" readonly class="readonly-input" placeholder="Otomatis terisi">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-tasks"></i> Rincian Pekerjaan</label>
                <textarea id="staffPekerjaan" rows="4" required placeholder="Jelaskan detail pekerjaan yang dilakukan..."></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-exclamation-triangle"></i> Permasalahan</label>
                <textarea id="staffPermasalahan" rows="3" required placeholder="Jelaskan masalah yang dihadapi..."></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-building"></i> Bagian</label>
                    <input type="text" id="staffBagian" value="Staff IT" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-chart-line"></i> Status</label>
                    <select id="staffStatus">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Keterangan</label>
                    <input type="text" id="staffKeterangan" placeholder="Catatan tambahan...">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Laporan</button>
                <button type="button" class="btn-secondary" onclick="resetForm('staff')"><i class="fas fa-undo-alt"></i> Reset</button>
            </div>
        </form>
    </div>
</div>

<!-- Form Asmen IT -->
<div id="tab-asmen" class="tab-content">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-chalkboard-user"></i>
            <h3>Form Laporan Asisten Manager IT</h3>
            <span class="badge">Manager</span>
        </div>
        <form id="asmenForm">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Tanggal</label>
                    <input type="date" id="asmenTanggal" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Hari</label>
                    <input type="text" id="asmenHari" readonly class="readonly-input" placeholder="Otomatis terisi">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-tasks"></i> Rincian Pekerjaan</label>
                <textarea id="asmenPekerjaan" rows="4" required placeholder="Jelaskan detail pekerjaan yang dilakukan..."></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-exclamation-triangle"></i> Permasalahan</label>
                <textarea id="asmenPermasalahan" rows="3" required placeholder="Jelaskan masalah yang dihadapi..."></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-building"></i> Bagian</label>
                    <input type="text" id="asmenBagian" value="Asisten Manager IT" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-chart-line"></i> Status</label>
                    <select id="asmenStatus">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Keterangan</label>
                    <input type="text" id="asmenKeterangan" placeholder="Catatan tambahan...">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Laporan</button>
                <button type="button" class="btn-secondary" onclick="resetForm('asmen')"><i class="fas fa-undo-alt"></i> Reset</button>
            </div>
        </form>
    </div>
</div>

<!-- Data Laporan -->
<div id="tab-laporan" class="tab-content">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-database"></i>
            <h3>Data Laporan IT</h3>
            <span class="badge" id="reportStats">Total: {{ $stats['total'] }}</span>
        </div>
        <div class="filter-bar">
            <select id="filterBagian" onchange="filterTable()">
                <option value="all">Semua Bagian</option>
                <option value="Staff IT">Staff IT</option>
                <option value="Asisten Manager IT">Asmen IT</option>
            </select>
            <select id="filterStatus" onchange="filterTable()">
                <option value="all">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
            <input type="text" id="searchInput" placeholder="Cari pekerjaan/masalah..." onkeyup="filterTable()">
            <div class="export-group">
                <button onclick="exportToExcel()" class="btn-excel"><i class="fas fa-file-excel"></i> Excel</button>
                <button onclick="exportToPDF()" class="btn-pdf"><i class="fas fa-file-pdf"></i> PDF</button>
                <button onclick="exportToWord()" class="btn-word"><i class="fas fa-file-word"></i> Word</button>
                <button onclick="loadData()" class="btn-secondary"><i class="fas fa-sync-alt"></i> Refresh</button>
            </div>
        </div>
        <div class="table-wrapper">
            <table id="reportTable">
                <thead>
                    <tr>
                        <th>No Laporan</th><th>Hari</th><th>Tanggal</th>
                        <th>Rincian Pekerjaan</th><th>Permasalahan</th>
                        <th>Bagian</th><th>Status</th><th>Keterangan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <tr><td colspan="9" style="text-align:center; padding:40px;">Loading data...</td</tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Review Laporan -->
<div id="tab-review" class="tab-content">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-eye"></i>
            <h3>Review Laporan IT</h3>
            <span class="badge">View Only</span>
        </div>
        <div class="filter-bar">
            <select id="reviewFilterBagian" onchange="filterReviewTable()">
                <option value="all">Semua Bagian</option>
                <option value="Staff IT">Staff IT</option>
                <option value="Asisten Manager IT">Asmen IT</option>
            </select>
            <select id="reviewFilterStatus" onchange="filterReviewTable()">
                <option value="all">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
            <div class="export-group">
                <button onclick="exportReviewToPDF()" class="btn-pdf"><i class="fas fa-file-pdf"></i> Export PDF</button>
                <button onclick="exportReviewToExcel()" class="btn-excel"><i class="fas fa-file-excel"></i> Export Excel</button>
            </div>
        </div>
        <div class="table-wrapper">
            <table id="reviewTable">
                <thead><tr><th>No</th><th>Tanggal</th><th>Pekerjaan</th><th>Bagian</th><th>Status</th><th>Keterangan</th></tr></thead>
                <tbody id="reviewTableBody"><tr><td colspan="6" style="text-align:center; padding:40px;">Loading...</td</tr></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Laporan</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editId">
            <div class="form-group">
                <label>Rincian Pekerjaan</label>
                <textarea id="editPekerjaan" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Permasalahan</label>
                <textarea id="editPermasalahan" rows="2"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Status</label>
                    <select id="editStatus">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" id="editKeterangan">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="saveEdit()" class="btn-primary">Simpan Perubahan</button>
            <button onclick="closeModal()" class="btn-secondary">Batal</button>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay" style="display:none">
    <div class="loading-card">
        <div class="loading-spinner"></div>
        <h3>Memproses...</h3>
        <p>Harap tunggu sebentar</p>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast"></div>
@endsection

@push('scripts')
<script>
    var API_URL = '/api/reports';
    var allData = [];
    var filteredData = [];

    function getDayFromDate(dateString) {
        var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        var date = new Date(dateString);
        return days[date.getDay()];
    }

    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date().toISOString().split('T')[0];
        
        var staffTgl = document.getElementById('staffTanggal');
        var staffHari = document.getElementById('staffHari');
        if (staffTgl) {
            staffTgl.value = today;
            if (staffHari) staffHari.value = getDayFromDate(today);
            staffTgl.addEventListener('change', function() {
                if (staffHari) staffHari.value = getDayFromDate(this.value);
            });
        }
        
        var asmenTgl = document.getElementById('asmenTanggal');
        var asmenHari = document.getElementById('asmenHari');
        if (asmenTgl) {
            asmenTgl.value = today;
            if (asmenHari) asmenHari.value = getDayFromDate(today);
            asmenTgl.addEventListener('change', function() {
                if (asmenHari) asmenHari.value = getDayFromDate(this.value);
            });
        }
        
        var staffForm = document.getElementById('staffForm');
        var asmenForm = document.getElementById('asmenForm');
        if (staffForm) {
            staffForm.addEventListener('submit', function(e) { e.preventDefault(); saveReport('staff'); });
        }
        if (asmenForm) {
            asmenForm.addEventListener('submit', function(e) { e.preventDefault(); saveReport('asmen'); });
        }
        
        var tabs = document.querySelectorAll('.tab-btn');
        tabs.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var tabId = this.getAttribute('data-tab');
                tabs.forEach(function(b) { b.classList.remove('active'); });
                var contents = document.querySelectorAll('.tab-content');
                contents.forEach(function(c) { c.classList.remove('active'); });
                this.classList.add('active');
                var activeContent = document.getElementById('tab-' + tabId);
                if (activeContent) activeContent.classList.add('active');
                if (tabId === 'laporan') filterTable();
                if (tabId === 'review') filterReviewTable();
            });
        });
        
        loadData();
    });

    function showLoading(msg) {
        var message = msg || 'Memproses...';
        var overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            var title = overlay.querySelector('h3');
            if (title) title.textContent = message;
            overlay.style.display = 'flex';
        }
    }
    
    function hideLoading() {
        var overlay = document.getElementById('loadingOverlay');
        if (overlay) overlay.style.display = 'none';
    }
    
    function showToast(msg, type) {
        var toast = document.getElementById('toast');
        if (!toast) return;
        var toastType = type || 'success';
        toast.textContent = msg;
        toast.className = 'toast ' + toastType + ' show';
        setTimeout(function() {
            toast.classList.remove('show');
        }, 3000);
    }

    async function loadData() {
        showLoading('Mengambil data...');
        try {
            var response = await fetch(API_URL);
            var result = await response.json();
            if (result.success) {
                allData = result.data || [];
                filterTable();
                filterReviewTable();
                updateStats();
            } else {
                throw new Error(result.message);
            }
        } catch(e) {
            console.error('Error:', e);
            showToast('Gagal load data', 'error');
            allData = [];
        }
        hideLoading();
    }

    function updateStats() {
        var completed = allData.filter(function(d) { return d.status === 'Completed'; }).length;
        var progress = allData.filter(function(d) { return d.status === 'In Progress'; }).length;
        var pending = allData.filter(function(d) { return d.status === 'Pending'; }).length;
        
        var statSelesai = document.getElementById('statSelesai');
        var statProgress = document.getElementById('statProgress');
        var statPending = document.getElementById('statPending');
        var reportStats = document.getElementById('reportStats');
        
        if (statSelesai) statSelesai.textContent = completed;
        if (statProgress) statProgress.textContent = progress;
        if (statPending) statPending.textContent = pending;
        if (reportStats) reportStats.innerHTML = 'Total: ' + allData.length;
    }

    async function saveReport(type) {
        var p = type === 'staff' ? 'staff' : 'asmen';
        
        var tanggal = document.getElementById(p + 'Tanggal');
        var hariInput = document.getElementById(p + 'Hari');
        var pekerjaan = document.getElementById(p + 'Pekerjaan');
        var permasalahan = document.getElementById(p + 'Permasalahan');
        var bagian = document.getElementById(p + 'Bagian');
        var status = document.getElementById(p + 'Status');
        var keterangan = document.getElementById(p + 'Keterangan');
        
        var day = hariInput ? hariInput.value : (tanggal ? getDayFromDate(tanggal.value) : '');
        
        var data = {
            day: day,
            date: tanggal ? tanggal.value : '',
            work_description: pekerjaan ? pekerjaan.value : '',
            problem: permasalahan ? permasalahan.value : '',
            department: bagian ? bagian.value : '',
            status: status ? status.value : 'Pending',
            note: keterangan ? (keterangan.value || '-') : '-',
            _token: document.querySelector('meta[name="csrf-token"]')?.content || ''
        };
        
        if (!data.date) { showToast('Pilih tanggal!', 'error'); return; }
        if (!data.work_description) { showToast('Isi rincian pekerjaan!', 'error'); return; }
        if (!data.problem) { showToast('Isi permasalahan!', 'error'); return; }
        
        showLoading('Menyimpan...');
        try {
            var response = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            var result = await response.json();
            if (result.success) {
                await loadData();
                resetForm(type);
                showToast('Data berhasil disimpan!', 'success');
            } else {
                throw new Error(result.message);
            }
        } catch(e) {
            console.error('Error:', e);
            showToast('Gagal menyimpan data', 'error');
        }
        hideLoading();
    }
    
    async function deleteReport(id, no) {
        if (!confirm('Hapus laporan ' + no + '?')) return;
        showLoading('Menghapus...');
        try {
            var response = await fetch(API_URL + '/' + id, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' }
            });
            var result = await response.json();
            if (result.success) {
                await loadData();
                showToast('Data berhasil dihapus!', 'success');
            } else {
                throw new Error(result.message);
            }
        } catch(e) {
            console.error('Error:', e);
            showToast('Gagal menghapus data', 'error');
        }
        hideLoading();
    }
    
    function openEditModal(report) {
        var editId = document.getElementById('editId');
        var editPekerjaan = document.getElementById('editPekerjaan');
        var editPermasalahan = document.getElementById('editPermasalahan');
        var editStatus = document.getElementById('editStatus');
        var editKeterangan = document.getElementById('editKeterangan');
        
        if (editId) editId.value = report.id;
        if (editPekerjaan) editPekerjaan.value = report.work_description;
        if (editPermasalahan) editPermasalahan.value = report.problem;
        if (editStatus) editStatus.value = report.status;
        if (editKeterangan) editKeterangan.value = report.note || '';
        
        var modal = document.getElementById('editModal');
        if (modal) modal.style.display = 'flex';
    }
    
    async function saveEdit() {
        var id = document.getElementById('editId')?.value;
        var pekerjaan = document.getElementById('editPekerjaan')?.value;
        var permasalahan = document.getElementById('editPermasalahan')?.value;
        var status = document.getElementById('editStatus')?.value;
        var keterangan = document.getElementById('editKeterangan')?.value;
        
        var data = {
            work_description: pekerjaan,
            problem: permasalahan,
            status: status,
            note: keterangan || '-',
            _token: document.querySelector('meta[name="csrf-token"]')?.content || ''
        };
        
        showLoading('Menyimpan...');
        try {
            var response = await fetch(API_URL + '/' + id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            var result = await response.json();
            if (result.success) {
                await loadData();
                closeModal();
                showToast('Data berhasil diupdate!', 'success');
            } else {
                throw new Error(result.message);
            }
        } catch(e) {
            console.error('Error:', e);
            showToast('Gagal mengupdate data', 'error');
        }
        hideLoading();
    }
    
    function closeModal() {
        var modal = document.getElementById('editModal');
        if (modal) modal.style.display = 'none';
    }
    
    function resetForm(type) {
        var p = type === 'staff' ? 'staff' : 'asmen';
        var today = new Date().toISOString().split('T')[0];
        
        var tanggal = document.getElementById(p + 'Tanggal');
        var pekerjaan = document.getElementById(p + 'Pekerjaan');
        var permasalahan = document.getElementById(p + 'Permasalahan');
        var keterangan = document.getElementById(p + 'Keterangan');
        var status = document.getElementById(p + 'Status');
        var hari = document.getElementById(p + 'Hari');
        
        if (tanggal) tanggal.value = today;
        if (hari) hari.value = getDayFromDate(today);
        if (pekerjaan) pekerjaan.value = '';
        if (permasalahan) permasalahan.value = '';
        if (keterangan) keterangan.value = '';
        if (status) status.value = 'Pending';
    }
    
    function filterTable() {
        var bagianEl = document.getElementById('filterBagian');
        var statusEl = document.getElementById('filterStatus');
        var searchEl = document.getElementById('searchInput');
        
        var bagian = bagianEl ? bagianEl.value : 'all';
        var status = statusEl ? statusEl.value : 'all';
        var search = searchEl ? searchEl.value.toLowerCase() : '';
        
        filteredData = allData.filter(function(item) {
            if (bagian !== 'all' && item.department !== bagian) return false;
            if (status !== 'all' && item.status !== status) return false;
            if (search && item.work_description.toLowerCase().indexOf(search) === -1 && 
                item.problem.toLowerCase().indexOf(search) === -1) return false;
            return true;
        });
        refreshTable();
    }
    
    function filterReviewTable() {
        var bagianEl = document.getElementById('reviewFilterBagian');
        var statusEl = document.getElementById('reviewFilterStatus');
        
        var bagian = bagianEl ? bagianEl.value : 'all';
        var status = statusEl ? statusEl.value : 'all';
        
        var reviewData = allData.filter(function(item) {
            if (bagian !== 'all' && item.department !== bagian) return false;
            if (status !== 'all' && item.status !== status) return false;
            return true;
        });
        refreshReviewTable(reviewData);
    }
    
    function refreshTable() {
        var tbody = document.getElementById('tableBody');
        if (!tbody) return;
        tbody.innerHTML = '';
        
        if (!filteredData.length) {
            tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; padding:40px;">📭 Tidak ada data</td></tr>';
            return;
        }
        
        filteredData.forEach(function(r) {
            var row = tbody.insertRow();
            row.insertCell(0).innerHTML = '<strong>' + escapeHtml(r.report_no) + '</strong>';
            row.insertCell(1).textContent = r.day || '-';
            row.insertCell(2).textContent = r.date || '-';
            row.insertCell(3).innerHTML = '<div style="max-width:250px">' + escapeHtml(r.work_description) + '</div>';
            row.insertCell(4).innerHTML = '<div style="max-width:250px">' + escapeHtml(r.problem) + '</div>';
            row.insertCell(5).textContent = r.department || '-';
            row.insertCell(6).innerHTML = getStatusBadge(r.status);
            row.insertCell(7).innerHTML = escapeHtml(r.note || '-');
            
            var actionCell = row.insertCell(8);
            var editBtn = document.createElement('button');
            editBtn.innerHTML = '<i class="fas fa-edit"></i>';
            editBtn.className = 'btn-edit';
            editBtn.onclick = function() { openEditModal(r); };
            
            var delBtn = document.createElement('button');
            delBtn.innerHTML = '<i class="fas fa-trash"></i>';
            delBtn.className = 'btn-delete';
            delBtn.onclick = function() { deleteReport(r.id, r.report_no); };
            
            actionCell.appendChild(editBtn);
            actionCell.appendChild(delBtn);
        });
    }
    
    function refreshReviewTable(data) {
        var tbody = document.getElementById('reviewTableBody');
        if (!tbody) return;
        tbody.innerHTML = '';
        
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:40px;">📭 Tidak ada数据</td></tr>';
            return;
        }
        
        data.forEach(function(r) {
            var row = tbody.insertRow();
            row.insertCell(0).innerHTML = '<strong>' + escapeHtml(r.report_no) + '</strong>';
            row.insertCell(1).textContent = r.date || '-';
            row.insertCell(2).innerHTML = '<div style="max-width:350px">' + escapeHtml(r.work_description) + '</div>';
            row.insertCell(3).textContent = r.department || '-';
            row.insertCell(4).innerHTML = getStatusBadge(r.status);
            row.insertCell(5).innerHTML = escapeHtml(r.note || '-');
        });
    }
    
    function getStatusBadge(status) {
        if (status === 'Completed') {
            return '<span class="status-badge status-completed"><i class="fas fa-check-circle"></i> Completed</span>';
        } else if (status === 'In Progress') {
            return '<span class="status-badge status-progress"><i class="fas fa-spinner fa-pulse"></i> In Progress</span>';
        } else {
            return '<span class="status-badge status-pending"><i class="fas fa-clock"></i> Pending</span>';
        }
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ==================== EXPORT EXCEL ====================
    async function exportToExcel() {
        var dataToExport = filteredData.length > 0 ? filteredData : allData;
        if (dataToExport.length === 0) {
            showToast('Tidak ada data untuk diexport', 'error');
            return;
        }
        
        showLoading('Menyiapkan file Excel...');
        
        var exportData = dataToExport.map(function(item) {
            return {
                'No Laporan': item.report_no,
                'Hari': item.day,
                'Tanggal': item.date,
                'Rincian Pekerjaan': item.work_description,
                'Permasalahan': item.problem,
                'Bagian': item.department,
                'Status': item.status,
                'Keterangan': item.note || '-'
            };
        });
        
        var ws = XLSX.utils.json_to_sheet(exportData);
        ws['!cols'] = [{wch:15}, {wch:10}, {wch:12}, {wch:40}, {wch:40}, {wch:20}, {wch:12}, {wch:20}];
        
        var wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Laporan IT BPRS');
        
        var fileName = 'Laporan_IT_BPRS_' + new Date().toISOString().slice(0,10) + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        hideLoading();
        showToast('Export Excel berhasil!', 'success');
    }
    
    // ==================== EXPORT PDF ====================
    async function exportToPDF() {
        var dataToExport = filteredData.length > 0 ? filteredData : allData;
        if (dataToExport.length === 0) {
            showToast('Tidak ada data untuk diexport', 'error');
            return;
        }
        
        showLoading('Menyiapkan file PDF...');
        
        var logoUrl = '/images/photo1.png';
        var logoBase64 = '';
        
        try {
            var response = await fetch(logoUrl);
            var blob = await response.blob();
            logoBase64 = await new Promise(function(resolve) {
                var reader = new FileReader();
                reader.onloadend = function() { resolve(reader.result); };
                reader.readAsDataURL(blob);
            });
        } catch(e) {
            console.log('Logo load error');
        }
        
        var { jsPDF } = window.jspdf;
        var doc = new jsPDF('landscape');
        
        // Header background
        doc.setFillColor(30, 60, 114);
        doc.rect(0, 0, 297, 45, 'F');
        
        // Logo
        if (logoBase64) {
            doc.addImage(logoBase64, 'PNG', 14, 8, 30, 30);
        } else {
            doc.setFillColor(255, 255, 255);
            doc.rect(14, 8, 30, 30, 'F');
            doc.setTextColor(30, 60, 114);
            doc.setFontSize(20);
            doc.text('🏦', 24, 28);
        }
        
        // Judul
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('PT. BPRS AMANAH BANGSA', 55, 18);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text('Laporan Pekerjaan & Permasalahan IT', 55, 26);
        doc.setFontSize(8);
        doc.setTextColor(220, 220, 220);
        doc.text('Tanggal Export: ' + new Date().toLocaleString('id-ID'), 55, 34);
        
        // Data Table
        var tableData = dataToExport.map(function(item) {
            return [
                item.report_no,
                item.day,
                item.date,
                item.work_description,
                item.problem,
                item.department,
                item.status,
                item.note || '-'
            ];
        });
        
        doc.autoTable({
            head: [['No Laporan', 'Hari', 'Tanggal', 'Rincian Pekerjaan', 'Permasalahan', 'Bagian', 'Status', 'Keterangan']],
            body: tableData,
            startY: 52,
            theme: 'grid',
            styles: { fontSize: 7, cellPadding: 3, overflow: 'linebreak' },
            headStyles: { fillColor: [30, 60, 114], textColor: [255, 255, 255], fontStyle: 'bold', halign: 'center' },
            alternateRowStyles: { fillColor: [245, 245, 245] },
            columnStyles: {
                0: { cellWidth: 35 },
                1: { cellWidth: 20 },
                2: { cellWidth: 25 },
                3: { cellWidth: 50 },
                4: { cellWidth: 50 },
                5: { cellWidth: 30 },
                6: { cellWidth: 25 },
                7: { cellWidth: 35 }
            }
        });
        
        var fileName = 'Laporan_IT_BPRS_' + new Date().toISOString().slice(0,10) + '.pdf';
        doc.save(fileName);
        
        hideLoading();
        showToast('Export PDF berhasil!', 'success');
    }
    
    // ==================== EXPORT WORD (.doc dengan styling rapi) ====================
    async function exportToWord() {
        var dataToExport = filteredData.length > 0 ? filteredData : allData;
        if (dataToExport.length === 0) {
            showToast('Tidak ada data untuk diexport', 'error');
            return;
        }
        
        showLoading('Menyiapkan file Word...');
        
        var logoUrl = '/images/photo1.png';
        var logoBase64 = '';
        
        try {
            var response = await fetch(logoUrl);
            var blob = await response.blob();
            logoBase64 = await new Promise(function(resolve) {
                var reader = new FileReader();
                reader.onloadend = function() { resolve(reader.result); };
                reader.readAsDataURL(blob);
            });
        } catch(e) {
            console.log('Logo load error');
        }
        
        var today = new Date();
        var dateStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
        
        // HTML untuk Word dengan styling rapi
        var htmlContent = '<!DOCTYPE html>\n';
        htmlContent += '<html>\n';
        htmlContent += '<head>\n';
        htmlContent += '<meta charset="UTF-8">\n';
        htmlContent += '<title>Laporan IT BPRS Amanah Bangsa</title>\n';
        htmlContent += '<style>\n';
        htmlContent += '/* RESET */\n';
        htmlContent += '* { margin: 0; padding: 0; box-sizing: border-box; }\n';
        htmlContent += 'body { \n';
        htmlContent += '    font-family: "Calibri", "Segoe UI", Arial, sans-serif;\n';
        htmlContent += '    margin: 40px;\n';
        htmlContent += '    background: white;\n';
        htmlContent += '    font-size: 11pt;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '/* HEADER */\n';
        htmlContent += '.header-container {\n';
        htmlContent += '    margin-bottom: 30px;\n';
        htmlContent += '    border-bottom: 3px solid #1e3c72;\n';
        htmlContent += '    padding-bottom: 20px;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '.header-flex {\n';
        htmlContent += '    display: flex;\n';
        htmlContent += '    align-items: center;\n';
        htmlContent += '    gap: 20px;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '.logo-box {\n';
        htmlContent += '    width: 70px;\n';
        htmlContent += '    height: 70px;\n';
        htmlContent += '    background: #1e3c72;\n';
        htmlContent += '    border-radius: 12px;\n';
        htmlContent += '    display: flex;\n';
        htmlContent += '    align-items: center;\n';
        htmlContent += '    justify-content: center;\n';
        htmlContent += '    overflow: hidden;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '.logo-img-word {\n';
        htmlContent += '    width: 60px;\n';
        htmlContent += '    height: 60px;\n';
        htmlContent += '    object-fit: contain;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '.title-box {\n';
        htmlContent += '    flex: 1;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += 'h1 {\n';
        htmlContent += '    color: #1e3c72;\n';
        htmlContent += '    margin: 0;\n';
        htmlContent += '    font-size: 18pt;\n';
        htmlContent += '    font-weight: bold;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += 'h2 {\n';
        htmlContent += '    color: #2a5298;\n';
        htmlContent += '    margin: 5px 0 0 0;\n';
        htmlContent += '    font-size: 13pt;\n';
        htmlContent += '    font-weight: normal;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '.info-row {\n';
        htmlContent += '    display: flex;\n';
        htmlContent += '    justify-content: space-between;\n';
        htmlContent += '    margin-top: 15px;\n';
        htmlContent += '    padding-top: 10px;\n';
        htmlContent += '    border-top: 1px dashed #ccc;\n';
        htmlContent += '    font-size: 9pt;\n';
        htmlContent += '    color: #666;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '/* TABLE */\n';
        htmlContent += 'table {\n';
        htmlContent += '    width: 100%;\n';
        htmlContent += '    border-collapse: collapse;\n';
        htmlContent += '    margin-top: 20px;\n';
        htmlContent += '    font-size: 9pt;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += 'th {\n';
        htmlContent += '    background: #1e3c72;\n';
        htmlContent += '    color: white;\n';
        htmlContent += '    padding: 10px 8px;\n';
        htmlContent += '    text-align: center;\n';
        htmlContent += '    font-weight: bold;\n';
        htmlContent += '    border: 1px solid #2a5298;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += 'td {\n';
        htmlContent += '    border: 1px solid #ddd;\n';
        htmlContent += '    padding: 8px;\n';
        htmlContent += '    vertical-align: top;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += 'tr:nth-child(even) {\n';
        htmlContent += '    background: #f9f9f9;\n';
        htmlContent += '}\n';
        htmlContent += '\n';
        htmlContent += '/* STATUS BADGE */\n';
        htmlContent += '.status-completed { color: #28a745; font-weight: bold; }\n';
        htmlContent += '.status-progress { color: #ffc107; font-weight: bold; }\n';
        htmlContent += '.status-pending { color: #dc3545; font-weight: bold; }\n';
        htmlContent += '\n';
        htmlContent += '/* FOOTER */\n';
        htmlContent += '.footer {\n';
        htmlContent += '    text-align: center;\n';
        htmlContent += '    margin-top: 30px;\n';
        htmlContent += '    padding-top: 15px;\n';
        htmlContent += '    font-size: 8pt;\n';
        htmlContent += '    color: #999;\n';
        htmlContent += '    border-top: 1px solid #ddd;\n';
        htmlContent += '}\n';
        htmlContent += '</style>\n';
        htmlContent += '</head>\n';
        htmlContent += '<body>\n';
        
        // HEADER
        htmlContent += '<div class="header-container">\n';
        htmlContent += '<div class="header-flex">\n';
        htmlContent += '<div class="logo-box">\n';
        if (logoBase64) {
            htmlContent += '<img src="' + logoBase64 + '" class="logo-img-word">\n';
        } else {
            htmlContent += '<span style="font-size: 40px;">🏦</span>\n';
        }
        htmlContent += '</div>\n';
        htmlContent += '<div class="title-box">\n';
        htmlContent += '<h1>PT. BPRS AMANAH BANGSA</h1>\n';
        htmlContent += '<h2>Laporan Pekerjaan & Permasalahan IT</h2>\n';
        htmlContent += '</div>\n';
        htmlContent += '</div>\n';
        
        // INFO
        var filterText = document.getElementById('filterBagian')?.value || 'Semua';
        if (filterText === 'all') filterText = 'Semua Bagian';
        htmlContent += '<div class="info-row">\n';
        htmlContent += '<span>📅 Tanggal Export: ' + new Date().toLocaleString('id-ID') + '</span>\n';
        htmlContent += '<span>🔍 Filter: ' + filterText + '</span>\n';
        htmlContent += '<span>📊 Total Data: ' + dataToExport.length + ' laporan</span>\n';
        htmlContent += '</div>\n';
        htmlContent += '</div>\n';
        
        // TABLE
        htmlContent += '<table>\n';
        htmlContent += '<thead>\n';
        htmlContent += '<tr>\n';
        htmlContent += '<th style="width:12%">No Laporan</th>\n';
        htmlContent += '<th style="width:8%">Hari</th>\n';
        htmlContent += '<th style="width:10%">Tanggal</th>\n';
        htmlContent += '<th style="width:20%">Rincian Pekerjaan</th>\n';
        htmlContent += '<th style="width:20%">Permasalahan</th>\n';
        htmlContent += '<th style="width:12%">Bagian</th>\n';
        htmlContent += '<th style="width:8%">Status</th>\n';
        htmlContent += '<th style="width:10%">Keterangan</th>\n';
        htmlContent += '</tr>\n';
        htmlContent += '</thead>\n';
        htmlContent += '<tbody>\n';
        
        dataToExport.forEach(function(item) {
            var statusClass = '';
            if (item.status === 'Completed') statusClass = 'status-completed';
            else if (item.status === 'In Progress') statusClass = 'status-progress';
            else statusClass = 'status-pending';
            
            htmlContent += '<tr>\n';
            htmlContent += '<td><strong>' + escapeHtml(item.report_no) + '</strong></td>\n';
            htmlContent += '<td>' + escapeHtml(item.day) + '</td>\n';
            htmlContent += '<td>' + escapeHtml(item.date) + '</td>\n';
            htmlContent += '<td>' + escapeHtml(item.work_description) + '</td>\n';
            htmlContent += '<td>' + escapeHtml(item.problem) + '</td>\n';
            htmlContent += '<td>' + escapeHtml(item.department) + '</td>\n';
            htmlContent += '<td class="' + statusClass + '">' + escapeHtml(item.status) + '</td>\n';
            htmlContent += '<td>' + escapeHtml(item.note || '-') + '</td>\n';
            htmlContent += '</tr>\n';
        });
        
        htmlContent += '</tbody>\n';
        htmlContent += '</table>\n';
        
        // FOOTER
        htmlContent += '<div class="footer">\n';
        htmlContent += 'Sistem Informasi Laporan IT - BPRS Amanah Bangsa<br>\n';
        htmlContent += 'Dokumen ini dicetak secara elektronik\n';
        htmlContent += '</div>\n';
        htmlContent += '</body>\n';
        htmlContent += '</html>';
        
        var blob = new Blob([htmlContent], { type: 'application/msword' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'Laporan_IT_BPRS_' + dateStr + '.doc';
        link.click();
        URL.revokeObjectURL(link.href);
        
        hideLoading();
        showToast('Export Word berhasil!', 'success');
    }
    
    // ==================== EXPORT REVIEW ====================
    async function exportReviewToPDF() {
        var bagian = document.getElementById('reviewFilterBagian')?.value || 'all';
        var status = document.getElementById('reviewFilterStatus')?.value || 'all';
        
        var reviewData = allData;
        if (bagian !== 'all') reviewData = reviewData.filter(function(d) { return d.department === bagian; });
        if (status !== 'all') reviewData = reviewData.filter(function(d) { return d.status === status; });
        
        if (reviewData.length === 0) {
            showToast('Tidak ada data untuk diexport', 'error');
            return;
        }
        
        showLoading('Menyiapkan file PDF...');
        
        var { jsPDF } = window.jspdf;
        var doc = new jsPDF('landscape');
        
        doc.setFillColor(30, 60, 114);
        doc.rect(0, 0, 297, 40, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(14);
        doc.setFont('helvetica', 'bold');
        doc.text('PT. BPRS AMANAH BANGSA', 14, 18);
        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text('Review Laporan Pekerjaan & Permasalahan IT', 14, 26);
        doc.setFontSize(8);
        doc.text('Filter Bagian: ' + (bagian === 'all' ? 'Semua' : bagian), 14, 33);
        doc.text('Tanggal Export: ' + new Date().toLocaleString('id-ID'), 200, 33);
        
        var tableData = reviewData.map(function(item) {
            return [
                item.report_no,
                item.date,
                item.work_description.substring(0, 55),
                item.department,
                item.status,
                (item.note || '-').substring(0, 35)
            ];
        });
        
        doc.autoTable({
            head: [['No Laporan', 'Tanggal', 'Rincian Pekerjaan', 'Bagian', 'Status', 'Keterangan']],
            body: tableData,
            startY: 45,
            theme: 'grid',
            styles: { fontSize: 8, cellPadding: 3 },
            headStyles: { fillColor: [30, 60, 114], textColor: [255, 255, 255], fontStyle: 'bold', halign: 'center' },
            alternateRowStyles: { fillColor: [245, 245, 245] }
        });
        
        doc.save('Review_Laporan_IT_BPRS_' + new Date().toISOString().slice(0,10) + '.pdf');
        
        hideLoading();
        showToast('Export PDF berhasil!', 'success');
    }
    
    function exportReviewToExcel() {
        var bagian = document.getElementById('reviewFilterBagian')?.value || 'all';
        var status = document.getElementById('reviewFilterStatus')?.value || 'all';
        
        var reviewData = allData;
        if (bagian !== 'all') reviewData = reviewData.filter(function(d) { return d.department === bagian; });
        if (status !== 'all') reviewData = reviewData.filter(function(d) { return d.status === status; });
        
        if (reviewData.length === 0) {
            showToast('Tidak ada data untuk diexport', 'error');
            return;
        }
        
        var exportData = reviewData.map(function(item) {
            return {
                'No Laporan': item.report_no,
                'Tanggal': item.date,
                'Rincian Pekerjaan': item.work_description,
                'Permasalahan': item.problem,
                'Bagian': item.department,
                'Status': item.status,
                'Keterangan': item.note || '-'
            };
        });
        
        var ws = XLSX.utils.json_to_sheet(exportData);
        var wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Review Laporan');
        XLSX.writeFile(wb, 'Review_Laporan_IT_BPRS_' + new Date().toISOString().slice(0,10) + '.xlsx');
        showToast('Export Excel berhasil!', 'success');
    }
</script>
@endpush