@extends('home.layouts.master')

@section('content')
<link href="{{ asset('assets/css/home/internship.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Pendaftaran Internship</h1>
        <h1>Dinas Pendidikan dan Kebudayaan Kota Malang</h1>
        <p class="hero-description">Kami mengundang Anda untuk berpartisipasi dalam program magang kami. Pastikan Anda
            telah membaca Informasi di bawah ini sebelum melakukan pendaftaran.</p>
        <button class="btn btn-primary"
            onclick="document.getElementById('info').scrollIntoView({behavior: 'smooth'})">BACA INFORMASI</button>
    </div>
</section>

<!-- Main Container -->
<div class="main-container">
    <!-- Informasi Section -->
    <section class="info-section" id="info">
        <h2>Informasi Penting Tentang Internship</h2>
        <div class="info-grid">
            @forelse($internshipInfos as $info)
            <div class="info-card {{ $info->is_downloadable ? 'download-card' : '' }}">
                <div class="info-icon">
                    <i class="{{ $info->icon }}"></i>
                </div>
                <div class="info-card-content">
                    <h3>{{ $info->title }}</h3>
                    <p>{!! nl2br(e($info->description)) !!}</p>
                    @if($info->is_downloadable && $info->file_path)
                    <a href="{{ Storage::url($info->file_path) }}" download class="btn btn-primary btn-small">{{ $info->download_text ?: 'DOWNLOAD' }}</a>
                    @endif
                </div>
            </div>
            @empty
            <!-- Fallback content matches reference -->
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div class="info-card-content">
                    <h3>Tujuan Program</h3>
                    <p>Bertujuan untuk memberikan pengalaman praktis kepada mahasiswa di bidang pendidikan.</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="info-card-content">
                    <h3>Kualifikasi</h3>
                    <p>Siswa/Mahasiswa dari semua jurusan dapat mendaftar.</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-card-content">
                    <h3>Durasi Magang</h3>
                    <p>Durasi magang bisa menyesuaikan kebutuhan dari peraturan kampus.</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="info-card-content">
                    <h3>Dokumen Persyaratan</h3>
                    <p>Sertakan <strong>surat pengantar kampus/sekolah</strong>, <strong>identitas mahasiswa/siswa (KTM/Kartu Pelajar)</strong>, dan <strong>Surat pernyataan kesanggupan</strong> dalam mengikuti Internship di Dinas Pendidikan dan Kebudayaan Kota Malang.</p>
                </div>
            </div>

            <div class="info-card download-card">
                <div class="info-icon">
                    <i class="fas fa-download"></i>
                </div>
                <div class="info-card-content">
                    <h3>Download Guide Book</h3>
                    <p>Silakan unduh buku panduan magang berikut untuk informasi lebih lanjut.</p>
                    <a href="#" class="btn btn-primary btn-small">DOWNLOAD GUIDE BOOK</a>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="info-card-content">
                    <h3>Laporan Hasil Internship</h3>
                    <p>Melakukan pelaporan hasil magang yang ditandatangi oleh semua pejabat yang berwenang sesuai.</p>
                </div>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Form Pendaftaran Section -->
    <section class="form-section" id="form">
        <h2>Formulir Pendaftaran Internship</h2>
        <form class="registration-form" method="POST" action="{{ route('home.internship.store') }}"
            enctype="multipart/form-data" id="internship-form">
            @csrf

            {{-- Honeypot fields for bot protection --}}
            <div style="position: absolute; left: -9999px; opacity: 0; height: 0; overflow: hidden;" aria-hidden="true">
                <label for="website">Website (leave empty)</label>
                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="honeypot_time" id="honeypot_time" value="">

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Form Content - Classes match CSS --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="fullname">Nama Lengkap</label>
                    <input type="text" id="fullname" name="name" value="{{ old('name') }}" placeholder="Masukkan nama"
                        required>
                </div>
                <div class="form-group">
                    <label for="nim">Nomor Induk Mahasiswa/Siswa (NIM/NIS)</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM/NIS"
                        required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="university">Asal Perguruan Tinggi/Sekolah</label>
                    <input type="text" id="university" name="university" value="{{ old('university') }}"
                        placeholder="Masukkan asal perguruan tinggi/sekolah" required>
                </div>
                <div class="form-group">
                    <label for="major">Program Studi/Jurusan</label>
                    <input type="text" id="major" name="major" value="{{ old('major') }}"
                        placeholder="Masukkan program studi/jurusan" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="semester">Semester/Kelas</label>
                    <input type="text" id="semester" name="semester" value="{{ old('semester') }}"
                        placeholder="Masukkan semester/kelas" required>
                </div>
                <div class="form-group">
                    <label for="email">Alamat Email Aktif</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukkan alamat email" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Nomor Kontak</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                        placeholder="Masukkan nomor kontak" required>
                </div>
                <div class="form-group">
                    <label for="skills">Pengetahuan/Keterampilan yang Dimiliki</label>
                    <input type="text" id="skills" name="skills" value="{{ old('skills') }}"
                        placeholder="Masukkan Pengetahuan/Keterampilan anda" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="skills-learn">Pengetahuan/Keterampilan yang ingin didapatkan setelah Internship</label>
                    <input type="text" id="skills-learn" name="expected_skills" value="{{ old('expected_skills') }}"
                        placeholder="Masukkan pengalaman/keterampilan yang ingin anda dapat" required>
                </div>
                <div class="form-group">
                    <label for="date-range">Periode Pelaksanaan Magang (Tanggal Mulai dan Selesai)</label>
                    <div class="date-range-group">
                        <input type="date" id="date-start" name="start_date" value="{{ old('start_date') }}" required>
                        <span class="date-separator">hingga</span>
                        <input type="date" id="date-end" name="end_date" value="{{ old('end_date') }}" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="duration">Durasi Magang</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration') }}"
                        placeholder="Masukkan durasi magang" required>
                </div>
                <div class="form-group">
                    <label for="document">Unggah Dokumen Persyaratan</label>
                    <input type="file" id="document" name="document" required>
                    <small class="file-help">
                        <i class="fas fa-info-circle"></i> Maksimal ukuran file <strong>2MB</strong>. Format yang diterima: <strong>PDF, DOC, DOCX</strong>
                    </small>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">SUBMIT PENDAFTARAN</button>
            </div>
        </form>
    </section>
</div>

<!-- Success Modal -->
<div class="success-modal-overlay" id="successModal" style="display: none;">
    <div class="success-modal">
        <div class="success-icon">
            <img src="{{ asset('assets/img/icon/sukses-form.png') }}" alt="Sukses" style="width: 120px; height: 120px; object-fit: contain;">
        </div>
        <h2>Pendaftaran telah Terkirim!</h2>
        <p>Proses berjalan selama 3 hari. Silakan check email anda secara berkala!</p>
        <button class="btn btn-primary" onclick="closeSuccessModal()">KEMBALI</button>
    </div>
</div>

@endsection

@section('script')
<script>
    // Set honeypot timestamp when page loads
    document.addEventListener('DOMContentLoaded', function() {
        var honeypotField = document.getElementById('honeypot_time');
        if (honeypotField) {
            honeypotField.value = Math.floor(Date.now() / 1000);
        }
    });

    // AJAX Form submission
    var internshipForm = document.getElementById('internship-form');
    if (internshipForm) {
        internshipForm.addEventListener('submit', function(e) {
            e.preventDefault();

            var submitBtn = this.querySelector('button[type="submit"]');
            var originalText = submitBtn.innerHTML;

            // Prevent double submit
            if (submitBtn.disabled) {
                return false;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Mengirim...';

            // Create FormData
            var formData = new FormData(this);

            // Get CSRF token
            var csrfToken = document.querySelector('input[name="_token"]').value;

            // AJAX request
            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                })
                .then(function(response) {
                    // Get text first to see actual response
                    return response.text().then(function(text) {
                        // Try to parse as JSON
                        try {
                            var data = JSON.parse(text);
                            return {
                                status: response.status,
                                ok: response.ok,
                                data: data
                            };
                        } catch (e) {
                            // Not valid JSON - check if it looks like success anyway
                            if (response.ok && text.includes('success')) {
                                return {
                                    status: response.status,
                                    ok: true,
                                    data: {
                                        success: true
                                    }
                                };
                            }
                            throw new Error('Server mengembalikan response tidak valid');
                        }
                    });
                })
                .then(function(result) {
                    try {
                        if (result.ok && result.data.success) {
                            // Show success modal
                            showSuccessModal();
                            // Reset form
                            internshipForm.reset();
                            // Reset honeypot time
                            var honeypotTime = document.getElementById('honeypot_time');
                            if (honeypotTime) {
                                honeypotTime.value = Math.floor(Date.now() / 1000);
                            }
                            // Clear any error messages
                            clearFormErrors();
                        } else {
                            // Debug: Log error details
                            console.error('Validation Error:', result.data);
                            
                            // Show error message from server
                            if (result.data && result.data.message) {
                                alert(result.data.message);
                            } else if (result.data && result.data.errors) {
                                displayFormErrors(result.data.errors);
                            } else {
                                alert('Terjadi kesalahan. Silakan coba lagi.');
                            }
                        }
                    } catch (innerError) {
                        throw innerError;
                    }
                })
                .catch(function(error) {
                    alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
                })
                .finally(function() {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
        });
    }

    // File validation with SweetAlert
    var documentInput = document.getElementById('document');
    var maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
    var maxFileSizeMB = 2;
    var allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    var allowedExtensions = ['pdf', 'doc', 'docx'];

    function showFileError(title, message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: title,
                html: message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#388da8'
            });
        } else {
            alert(title + '\n\n' + message.replace(/<[^>]*>/g, ''));
        }
    }

    if (documentInput) {
        documentInput.addEventListener('change', function(e) {
            var file = e.target.files[0];
            var $input = this;
            var $formGroup = $input.closest('.form-group');
            
            // Remove existing error styling
            $input.classList.remove('input-error');
            var existingError = $formGroup.querySelector('.file-error-message');
            if (existingError) existingError.remove();

            if (file) {
                var fileName = file.name;
                var fileSize = file.size;
                var fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
                var fileExtension = fileName.split('.').pop().toLowerCase();

                // Check file type
                if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(fileExtension)) {
                    $input.classList.add('input-error');
                    showFileError(
                        'Format File Tidak Valid',
                        'File <strong>' + fileName + '</strong> tidak didukung.<br><br>' +
                        'Format yang diperbolehkan: <strong>PDF, DOC, DOCX</strong>'
                    );
                    e.target.value = '';
                    return;
                }

                // Check file size
                if (fileSize > maxFileSize) {
                    $input.classList.add('input-error');
                    showFileError(
                        'File Terlalu Besar',
                        'File <strong>' + fileName + '</strong> berukuran <strong>' + fileSizeMB + ' MB</strong>.<br><br>' +
                        'Maksimal ukuran file yang diperbolehkan adalah <strong>' + maxFileSizeMB + ' MB</strong>.'
                    );
                    e.target.value = '';
                    return;
                }

                // File valid - show success feedback
                $input.classList.remove('input-error');
            }
        });
    }

    // Show success modal function
    function showSuccessModal() {
        var modal = document.getElementById('successModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    // Close success modal function
    function closeSuccessModal() {
        var modal = document.getElementById('successModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Display form validation errors
    function displayFormErrors(errors) {
        clearFormErrors();
        var errorMessages = [];
        for (var field in errors) {
            if (errors.hasOwnProperty(field)) {
                errors[field].forEach(function(message) {
                    errorMessages.push(message);
                });
                // Highlight field with error
                var input = document.querySelector('[name="' + field + '"]');
                if (input) {
                    input.classList.add('input-error');
                }
            }
        }
        // Show error alert
        if (errorMessages.length > 0) {
            alert('Mohon perbaiki kesalahan berikut:\n\n' + errorMessages.join('\n'));
        }
    }

    // Clear form errors
    function clearFormErrors() {
        var errorInputs = document.querySelectorAll('.input-error');
        errorInputs.forEach(function(input) {
            input.classList.remove('input-error');
        });
    }

    // Close modal on overlay click
    var successModal = document.getElementById('successModal');
    if (successModal) {
        successModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeSuccessModal();
            }
        });
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSuccessModal();
        }
    });
</script>
@endsection