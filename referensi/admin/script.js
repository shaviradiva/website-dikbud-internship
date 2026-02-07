// Demo Credentials
const DEMO_EMAIL = 'admindikbudmalang@gmail.com';
const DEMO_PASSWORD = 'admin123';

// Global variables
let isLoggedIn = false;
let currentTab = 'dashboard';
let currentRegistrantId = null;
let allRegistrants = [];
let allInformation = [];

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadDataFromStorage();
    setupLoginForm();
    initializeData();
});

// ============== LOGIN FUNCTIONALITY ==============
function setupLoginForm() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (email === DEMO_EMAIL && password === DEMO_PASSWORD) {
                isLoggedIn = true;
                document.getElementById('loginModal').classList.remove('active');
                document.getElementById('adminDashboard').classList.remove('hidden');
                loadDashboard();
            } else {
                alert('Email atau password salah!');
            }
        });
    }
}

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.password-toggle i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.classList.remove('fa-eye-slash');
        toggleBtn.classList.add('fa-eye');
    } else {
        passwordInput.type = 'password';
        toggleBtn.classList.remove('fa-eye');
        toggleBtn.classList.add('fa-eye-slash');
    }
}

function logout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        isLoggedIn = false;
        document.getElementById('loginModal').classList.add('active');
        document.getElementById('adminDashboard').classList.add('hidden');
        document.getElementById('email').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').type = 'password';
        document.querySelector('.password-toggle i').classList.remove('fa-eye');
        document.querySelector('.password-toggle i').classList.add('fa-eye-slash');
    }
}

// ============== TAB SWITCHING ==============
function switchTab(tabName) {
    if (!isLoggedIn) return;
    
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => item.classList.remove('active'));
    
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
    
    event.target.closest('.menu-item').classList.add('active');
    
    currentTab = tabName;
    
    const adminContent = document.querySelector('.admin-content');
    if (adminContent) {
        adminContent.scrollTop = 0;
    }
    
    if (tabName === 'dashboard') {
        loadDashboard();
    } else if (tabName === 'information') {
        loadInformation();
    } else if (tabName === 'registrants') {
        loadRegistrants();
    }
}

// ============== SIDEBAR TOGGLE (Mobile) ==============
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

document.addEventListener('click', function(e) {
    if (window.innerWidth <= 768) {
        const sidebar = document.querySelector('.sidebar');
        const sidebarToggle = document.querySelector('.sidebar-toggle');
        
        if (sidebar && sidebarToggle && !sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// ============== DASHBOARD ==============
function loadDashboard() {
    document.getElementById('totalRegistrants').textContent = allRegistrants.length;
    document.getElementById('verifiedRegistrants').textContent = allRegistrants.filter(r => r.status === 'verified').length;
    document.getElementById('pendingRegistrants').textContent = allRegistrants.filter(r => r.status === 'pending').length;
    document.getElementById('totalInfo').textContent = allInformation.length;
    
    loadRecentRegistrants();
}

function loadRecentRegistrants() {
    const table = document.getElementById('recentRegistrantsTable');
    const recent = allRegistrants.slice(-5).reverse();
    
    if (recent.length === 0) {
        table.innerHTML = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
        return;
    }
    
    let html = '';
    recent.forEach((registrant, index) => {
        const statusClass = `status-${registrant.status}`;
        const statusText = getStatusText(registrant.status);
        
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${registrant.fullname}</td>
                <td>${registrant.email}</td>
                <td>${registrant.university}</td>
                <td>${new Date(registrant.dateSubmitted).toLocaleDateString('id-ID')}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
            </tr>
        `;
    });
    
    table.innerHTML = html;
}

function getStatusText(status) {
    const statuses = {
        'pending': 'Menunggu Verifikasi',
        'verified': 'Terverifikasi',
        'rejected': 'Ditolak'
    };
    return statuses[status] || status;
}

// ============== KELOLA INFORMASI ==============
function loadInformation() {
    const infoList = document.getElementById('infoList');
    
    if (allInformation.length === 0) {
        infoList.innerHTML = '<p class="text-center" style="grid-column: 1/-1; padding: 40px; color: #7f8c8d;">Belum ada informasi. Klik tombol "Tambah Informasi" untuk memulai.</p>';
        return;
    }
    
    let html = '';
    allInformation.forEach((info, index) => {
        let buttonHtml = '';
        if (info.buttonName && info.buttonLink) {
            buttonHtml = `<a href="${info.buttonLink}" class="btn btn-primary info-button" target="_blank">${info.buttonName}</a>`;
        }
        
        let iconHtml = '';
        if (info.icon && info.icon.startsWith('data:')) {
            iconHtml = `<img src="${info.icon}" alt="icon" style="width: 40px; height: 40px; object-fit: contain;">`;
        } else if (info.icon) {
            iconHtml = `<i class="${info.icon}"></i>`;
        }
        
        html += `
            <div class="info-card">
                <div class="info-card-icon">
                    ${iconHtml}
                </div>
                <h3>${info.title}</h3>
                <p>${info.description}</p>
                ${buttonHtml}
                <div class="info-card-actions">
                    <button class="edit-btn" onclick="editInfo(${index})">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="delete-btn" onclick="deleteInfo(${index})">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        `;
    });
    
    infoList.innerHTML = html;
}

function openInfoModal(index = null) {
    const modal = document.getElementById('infoModal');
    const form = document.getElementById('infoForm');
    const title = document.getElementById('infoModalTitle');
    
    form.reset();
    resetIconPreview();
    
    if (index !== null && allInformation[index]) {
        title.textContent = 'Edit Informasi';
        document.getElementById('infoTitle').value = allInformation[index].title;
        document.getElementById('infoDescription').value = allInformation[index].description;
        document.getElementById('infoButtonName').value = allInformation[index].buttonName || '';
        document.getElementById('infoButtonLink').value = allInformation[index].buttonLink || '';
        
        if (allInformation[index].icon) {
            displayIconPreview(allInformation[index].icon);
        }
        
        form.dataset.editIndex = index;
    } else {
        title.textContent = 'Tambah Informasi';
        delete form.dataset.editIndex;
    }
    
    modal.classList.add('active');
    setupIconUpload();
    
    form.onsubmit = function(e) {
        e.preventDefault();
        saveInfo();
    };
}

function closeInfoModal() {
    document.getElementById('infoModal').classList.remove('active');
}

function setupIconUpload() {
    const iconInput = document.getElementById('infoIcon');
    const iconPreview = document.getElementById('iconPreview');
    
    iconPreview.addEventListener('click', function() {
        iconInput.click();
    });
    
    iconInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                displayIconPreview(event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
}

function displayIconPreview(imageData) {
    const iconPreview = document.getElementById('iconPreview');
    
    const existingImg = iconPreview.querySelector('img');
    if (existingImg) {
        existingImg.remove();
    }
    
    const img = document.createElement('img');
    img.src = imageData;
    iconPreview.appendChild(img);
    iconPreview.classList.add('has-image');
}

function resetIconPreview() {
    const iconPreview = document.getElementById('iconPreview');
    const existingImg = iconPreview.querySelector('img');
    if (existingImg) {
        existingImg.remove();
    }
    iconPreview.classList.remove('has-image');
    document.getElementById('infoIcon').value = '';
}

function saveInfo() {
    const form = document.getElementById('infoForm');
    const editIndex = form.dataset.editIndex;
    const iconFile = document.getElementById('infoIcon').files[0];
    
    if (!iconFile && !editIndex) {
        alert('Harap pilih icon informasi!');
        return;
    }
    
    let iconData = null;
    if (iconFile) {
        const reader = new FileReader();
        reader.onload = function(e) {
            iconData = e.target.result;
            createInfoData(iconData, editIndex);
        };
        reader.readAsDataURL(iconFile);
    } else if (editIndex) {
        iconData = allInformation[editIndex].icon;
        createInfoData(iconData, editIndex);
    }
}

function createInfoData(iconData, editIndex) {
    const infoData = {
        title: document.getElementById('infoTitle').value,
        icon: iconData,
        description: document.getElementById('infoDescription').value,
        buttonName: document.getElementById('infoButtonName').value || null,
        buttonLink: document.getElementById('infoButtonLink').value || null
    };
    
    if (editIndex !== undefined) {
        allInformation[parseInt(editIndex)] = infoData;
    } else {
        allInformation.push(infoData);
    }
    
    saveDataToStorage();
    loadInformation();
    closeInfoModal();
    alert('Informasi berhasil disimpan!');
}

function editInfo(index) {
    openInfoModal(index);
}

function deleteInfo(index) {
    if (confirm('Apakah Anda yakin ingin menghapus informasi ini?')) {
        allInformation.splice(index, 1);
        saveDataToStorage();
        loadInformation();
        alert('Informasi berhasil dihapus!');
    }
}

// ============== KELOLA PENDAFTAR ==============
function loadRegistrants() {
    displayRegistrants(allRegistrants);
}

function displayRegistrants(registrants) {
    const table = document.getElementById('registrantsTable');
    
    if (registrants.length === 0) {
        table.innerHTML = '<tr><td colspan="12" class="text-center">Tidak ada data</td></tr>';
        return;
    }
    
    let html = '';
    registrants.forEach((registrant, index) => {
        const statusClass = `status-${registrant.status}`;
        const statusText = getStatusText(registrant.status);
        const dateRange = `${registrant['date-start']} - ${registrant['date-end']}`;
        const registrantIndex = allRegistrants.indexOf(registrant);
        
        html += `
            <tr>
                <td>${registrant.fullname}</td>
                <td>${registrant.nim}</td>
                <td>${registrant.university}</td>
                <td>${registrant.major}</td>
                <td>${registrant.email}</td>
                <td>${registrant.phone}</td>
                <td>${registrant.skills}</td>
                <td>${registrant['skills-learn']}</td>
                <td>${dateRange}</td>
                <td>${registrant.duration}</td>
                <td>
                    <button class="btn-download" onclick="downloadDocument(${registrantIndex})" title="Download dokumen persyaratan">
                        <i class="fas fa-download"></i> DOWNLOAD
                    </button>
                </td>
                <td>
                    <div class="status-container">
                        <span class="status-badge ${statusClass}">${statusText}</span>
                        <button class="btn-view-detail" onclick="viewRegistrant(${registrantIndex})" title="Edit detail dan ubah status">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    table.innerHTML = html;
}

function filterRegistrants() {
    const status = document.getElementById('statusFilter').value;
    const search = document.getElementById('searchInput').value.toLowerCase();
    
    let filtered = allRegistrants;
    
    if (status) {
        filtered = filtered.filter(r => r.status === status);
    }
    
    if (search) {
        filtered = filtered.filter(r =>
            r.fullname.toLowerCase().includes(search) ||
            r.email.toLowerCase().includes(search) ||
            r.nim.toLowerCase().includes(search) ||
            r.university.toLowerCase().includes(search)
        );
    }
    
    displayRegistrants(filtered);
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', filterRegistrants);
    }
});

function viewRegistrant(index) {
    const registrant = allRegistrants[index];
    currentRegistrantId = index;
    
    document.getElementById('regFullname').value = registrant.fullname;
    document.getElementById('regNIM').value = registrant.nim;
    document.getElementById('regEmail').value = registrant.email;
    document.getElementById('regPhone').value = registrant.phone;
    document.getElementById('regUniversity').value = registrant.university;
    document.getElementById('regMajor').value = registrant.major;
    document.getElementById('regSemester').value = registrant.semester;
    document.getElementById('regDuration').value = registrant.duration;
    document.getElementById('regSkills').value = registrant.skills;
    document.getElementById('regSkillsLearn').value = registrant['skills-learn'];
    document.getElementById('regDateStart').value = registrant['date-start'];
    document.getElementById('regDateEnd').value = registrant['date-end'];
    document.getElementById('regStatus').value = registrant.status;
    
    document.getElementById('registrantModal').classList.add('active');
}

function closeRegistrantModal() {
    document.getElementById('registrantModal').classList.remove('active');
}

function downloadDocument(index) {
    const registrant = allRegistrants[index];
    
    if (!registrant.document) {
        alert('Dokumen persyaratan tidak tersedia untuk pendaftar ini!');
        return;
    }
    
    if (registrant.document.startsWith('data:')) {
        const link = document.createElement('a');
        link.href = registrant.document;
        link.download = `dokumen_${registrant.fullname.replace(/\s+/g, '_')}_${registrant.nim}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    } else {
        const link = document.createElement('a');
        link.href = registrant.document;
        link.download = `dokumen_${registrant.fullname.replace(/\s+/g, '_')}_${registrant.nim}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

function deleteRegistrant(index) {
    if (confirm('Apakah Anda yakin ingin menghapus pendaftar ini?')) {
        allRegistrants.splice(index, 1);
        saveDataToStorage();
        closeRegistrantModal();
        loadRegistrants();
        alert('Pendaftar berhasil dihapus!');
    }
}

function deleteRegistrantConfirm(index) {
    deleteRegistrant(index);
}

document.addEventListener('DOMContentLoaded', function() {
    const registrantForm = document.getElementById('registrantForm');
    if (registrantForm) {
        registrantForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const registrant = allRegistrants[currentRegistrantId];
            registrant.status = document.getElementById('regStatus').value;
            
            saveDataToStorage();
            closeRegistrantModal();
            loadRegistrants();
            alert('Data pendaftar berhasil diperbarui!');
        });
    }
});

// ============== EXPORT DATA ==============
function exportData() {
    if (allRegistrants.length === 0) {
        alert('Tidak ada data untuk diexport');
        return;
    }
    
    let csv = 'No,Nama Lengkap,NIM/NIS,Email,Telepon,Institusi,Jurusan,Semester,Durasi Magang,Tanggal Mulai,Tanggal Selesai,Status\n';
    
    allRegistrants.forEach((registrant, index) => {
        csv += `${index + 1},`;
        csv += `"${registrant.fullname}",`;
        csv += `"${registrant.nim}",`;
        csv += `"${registrant.email}",`;
        csv += `"${registrant.phone}",`;
        csv += `"${registrant.university}",`;
        csv += `"${registrant.major}",`;
        csv += `"${registrant.semester}",`;
        csv += `"${registrant.duration}",`;
        csv += `${registrant['date-start']},`;
        csv += `${registrant['date-end']},`;
        csv += `"${getStatusText(registrant.status)}"\n`;
    });
    
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv));
    element.setAttribute('download', `pendaftar_internship_${new Date().toISOString().split('T')[0]}.csv`);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
    
    alert('Data berhasil diexport!');
}

// ============== LOCAL STORAGE ==============
function saveDataToStorage() {
    localStorage.setItem('adminInformation', JSON.stringify(allInformation));
    localStorage.setItem('adminRegistrants', JSON.stringify(allRegistrants));
}

function loadDataFromStorage() {
    const storedInfo = localStorage.getItem('adminInformation');
    const storedRegistrants = localStorage.getItem('adminRegistrants');
    
    if (storedInfo) {
        allInformation = JSON.parse(storedInfo);
    }
    
    if (storedRegistrants) {
        allRegistrants = JSON.parse(storedRegistrants);
    }
}

// ============== INITIALIZE DATA ==============
function initializeData() {
    if (allInformation.length === 0) {
        allInformation = [
            {
                title: 'Tujuan Program',
                icon: 'fas fa-bullseye',
                description: 'Bertujuan untuk memberikan pengalaman praktis kepada mahasiswa di bidang pendidikan.',
                buttonName: null,
                buttonLink: null
            },
            {
                title: 'Kualifikasi',
                icon: 'fas fa-users',
                description: 'Siswa/Mahasiswa dari semua jurusan dapat mendaftar dengan syarat dan ketentuan yang berlaku.',
                buttonName: null,
                buttonLink: null
            },
            {
                title: 'Durasi Magang',
                icon: 'fas fa-clock',
                description: 'Durasi magang bisa menyesuaikan kebutuhan dari peraturan kampus masing-masing.',
                buttonName: null,
                buttonLink: null
            },
            {
                title: 'Dokumen Persyaratan',
                icon: 'fas fa-file-alt',
                description: 'Sertakan surat pengantar kampus/sekolah, identitas mahasiswa/siswa, dan surat pernyataan kesanggupan.',
                buttonName: null,
                buttonLink: null
            },
            {
                title: 'Download Guide Book',
                icon: 'fas fa-download',
                description: 'Silakan unduh buku panduan magang untuk informasi lebih lanjut tentang program internship kami.',
                buttonName: 'Download Guide Book',
                buttonLink: 'Intern\'s Guide Dinas Pendidikan dan Kebudayaan Kota Malang.pdf'
            },
            {
                title: 'Laporan Hasil Internship',
                icon: 'fas fa-book',
                description: 'Melakukan pelaporan hasil magang yang ditandatangi oleh semua pejabat yang berwenang.',
                buttonName: null,
                buttonLink: null
            }
        ];
        saveDataToStorage();
    }
    
    if (allRegistrants.length === 0) {
        allRegistrants = [
            {
                fullname: 'Budi Santoso',
                nim: '2021001',
                email: 'budi@example.com',
                phone: '081234567890',
                university: 'Universitas Negeri Malang',
                major: 'Teknik Informatika',
                semester: '6',
                duration: '3 bulan',
                skills: 'PHP, JavaScript, MySQL',
                'skills-learn': 'Web Development Advanced',
                'date-start': '2024-02-01',
                'date-end': '2024-05-01',
                status: 'verified',
                dateSubmitted: '2024-01-15'
            },
            {
                fullname: 'Siti Nurhaliza',
                nim: '2021002',
                email: 'siti@example.com',
                phone: '081234567891',
                university: 'Universitas Brawijaya',
                major: 'Pendidikan Bahasa Indonesia',
                semester: '5',
                duration: '2 bulan',
                skills: 'Mengajar, Presentasi',
                'skills-learn': 'Manajemen Kelas',
                'date-start': '2024-03-01',
                'date-end': '2024-05-01',
                status: 'pending',
                dateSubmitted: '2024-01-20'
            }
        ];
        saveDataToStorage();
    }
}
