@extends('dashboard.layouts.master')
@section("title", "Kelola Informasi Internship ~ DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA MALANG")
@section("title_breadcumb", "Kelola Informasi Internship")
@section('css')
<style>
    .info-card {
        background: linear-gradient(135deg, #388da8 0%, #2a6b82 100%);
        border-radius: 12px;
        padding: 20px;
        color: white;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .info-card * {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        font-feature-settings: "liga" 0 !important;
        -webkit-font-feature-settings: "liga" 0 !important;
        -moz-font-feature-settings: "liga" 0 !important;
    }

    .info-card-icon i {
        font-family: 'Font Awesome 5 Free', 'Font Awesome 5 Brands', 'boxicons' !important;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .info-card-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }

    .info-card-icon i {
        font-size: 36px;
        color: white;
    }

    .info-card-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        text-align: center;
    }

    .info-card-desc {
        font-size: 13px;
        opacity: 0.9;
        flex-grow: 1;
        text-align: center;
        margin-bottom: 15px;
        min-height: 60px;
    }

    .info-card-actions {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .info-card-actions .btn {
        padding: 6px 16px;
        font-size: 12px;
        border-radius: 20px;
    }

    .info-card-actions .btn-light {
        background: white;
        color: #388da8;
        border: none;
    }

    .info-card-actions .btn-outline-light {
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: white;
    }

    .info-card-actions .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .add-card {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        min-height: 280px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .add-card:hover {
        border-color: #388da8;
        background: #f0f7fa;
    }

    .add-card i {
        font-size: 48px;
        color: #388da8;
        margin-bottom: 10px;
    }

    .add-card span {
        font-size: 16px;
        color: #388da8;
        font-weight: 500;
    }

    .downloadable-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.3);
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
    }

    .card-wrapper {
        position: relative;
        height: 100%;
    }

    /* Make all cards in same row equal height and width */
    .cards-row {
        display: flex;
        flex-wrap: wrap;
    }
    .cards-row > [class*="col-"] {
        display: flex;
    }
    .cards-row .card-wrapper {
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    .cards-row .info-card {
        flex: 1;
        width: 100%;
    }
    .cards-row .add-card {
        width: 100%;
    }

    /* Icon Preview Styles */
    .icon-preview-box {
        min-width: 50px;
        justify-content: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    .icon-preview-box i {
        font-size: 20px;
    }

    .icon-preview-box.valid {
        background: #d4edda;
        border-color: #28a745;
    }

    .icon-preview-box.valid i {
        color: #388da8;
    }

    .icon-preview-box.invalid {
        background: #fff3cd;
    }
</style>
@endsection
@section("breadcumb", "Kelola Informasi Internship")
@section("content")
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-end align-items-center mb-4">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                <i class="fa fa-plus"></i> Tambah Informasi
            </button>
        </div>
    </div>
</div>

<div class="row cards-row">
    @forelse ($table as $row)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card-wrapper">
            <div class="info-card" id="card-{{ $row->id }}">
                @if($row->is_downloadable)
                <span class="downloadable-badge">Downloadable</span>
                @endif
                <div class="info-card-icon">
                    <i class="{{ $row->icon ?: 'fas fa-info-circle' }}"></i>
                </div>
                <div class="info-card-title">{{ $row->title }}</div>
                <div class="info-card-desc">{{ $row->description }}</div>
                <div class="info-card-actions">
                    <button type="button" class="btn btn-light btn-edit" onclick="editInfo({{ $row->id }})">Edit</button>
                    <button type="button" class="btn btn-outline-light btn-delete" onclick="deleteInfo({{ $row->id }}, '{{ addslashes($row->title) }}')">Delete</button>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            Belum ada informasi. Klik tombol "Tambah Informasi" untuk menambahkan.
        </div>
    </div>
    @endforelse

    <!-- Add New Card -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="add-card" data-toggle="modal" data-target="#modalTambah">
            <span class="add-icon">+</span>
            <span>Tambah Informasi Baru</span>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('dashboard.internship.info.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">
                        <i class="fa fa-plus-circle text-primary"></i> Tambah Informasi Baru
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="title">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan judul informasi" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Masukkan deskripsi informasi" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="icon">Icon</label>
                        <div class="input-group">
                            <input type="text" class="form-control icon-input" id="icon" name="icon" placeholder="Contoh: fas fa-bullseye, fas fa-users" data-preview="icon_preview">
                            <div class="input-group-append">
                                <span class="input-group-text icon-preview-box" id="icon_preview">
                                    <i class="fas fa-question text-muted"></i>
                                </span>
                            </div>
                        </div>
                        <small class="text-muted">Gunakan class icon dari <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>. Preview akan muncul di samping.</small>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_downloadable" name="is_downloadable" onchange="toggleDownloadText('is_downloadable', 'download_text_group')">
                            <label class="custom-control-label" for="is_downloadable">Bisa Diunduh (Downloadable)</label>
                        </div>
                    </div>
                    <div class="form-group" id="download_text_group" style="display: none;">
                        <label for="download_text">Teks Tombol Download</label>
                        <input type="text" class="form-control" id="download_text" name="download_text" placeholder="Contoh: Download Guide Book, Download Formulir">
                        <small class="text-muted">Jika kosong, akan menggunakan "DOWNLOAD"</small>
                    </div>
                    <div class="form-group" id="file_group">
                        <label for="file_path">File (PDF, DOC, DOCX - Max 2MB)</label>
                        <input type="file" class="form-control-file" id="file_path" name="file_path" accept=".pdf,.doc,.docx">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">
                        <i class="fa fa-edit text-primary"></i> Edit Informasi
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_title">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_title" name="title" placeholder="Masukkan judul informasi" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_description" name="description" rows="4" placeholder="Masukkan deskripsi informasi" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit_icon">Icon</label>
                        <div class="input-group">
                            <input type="text" class="form-control icon-input" id="edit_icon" name="icon" placeholder="Contoh: fas fa-bullseye, fas fa-users" data-preview="edit_icon_preview">
                            <div class="input-group-append">
                                <span class="input-group-text icon-preview-box" id="edit_icon_preview">
                                    <i class="fas fa-question text-muted"></i>
                                </span>
                            </div>
                        </div>
                        <small class="text-muted">Gunakan class icon dari <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>. Preview akan muncul di samping.</small>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="edit_is_downloadable" name="is_downloadable" onchange="toggleDownloadText('edit_is_downloadable', 'edit_download_text_group')">
                            <label class="custom-control-label" for="edit_is_downloadable">Bisa Diunduh (Downloadable)</label>
                        </div>
                    </div>
                    <div class="form-group" id="edit_download_text_group" style="display: none;">
                        <label for="edit_download_text">Teks Tombol Download</label>
                        <input type="text" class="form-control" id="edit_download_text" name="download_text" placeholder="Contoh: Download Guide Book, Download Formulir">
                        <small class="text-muted">Jika kosong, akan menggunakan "DOWNLOAD"</small>
                    </div>
                    <div class="form-group">
                        <label for="edit_file_path">File (PDF, DOC, DOCX - Max 2MB)</label>
                        <input type="file" class="form-control-file" id="edit_file_path" name="file_path" accept=".pdf,.doc,.docx">
                        <small class="text-muted" id="current_file"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="formDelete" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fa fa-exclamation-triangle text-warning" style="font-size: 64px;"></i>
                    <h4 class="mt-3">Konfirmasi Hapus</h4>
                    <p class="text-muted">Apakah Anda yakin ingin menghapus informasi:<br><strong id="delete_title"></strong>?</p>
                    <p class="text-danger small">Tindakan ini tidak dapat dibatalkan!</p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4"><i class="fa fa-trash"></i> Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section("script")
<script>
    // Data dari controller
    var infoData = {!! $infoJson !!};

    // Icon Preview Function
    function updateIconPreview(inputEl) {
        var iconClass = $(inputEl).val().trim();
        var previewId = $(inputEl).data('preview');
        var $preview = $('#' + previewId);

        if (!iconClass) {
            $preview.html('<i class="fas fa-question text-muted"></i>');
            $preview.removeClass('valid invalid');
            return;
        }

        // Create a test icon element
        var $testIcon = $('<i>').addClass(iconClass);
        $preview.html($testIcon);

        // Check if icon is valid by seeing if it has content
        // Font Awesome icons have ::before pseudo-element
        setTimeout(function() {
            var iconEl = $preview.find('i')[0];
            if (iconEl) {
                var computedStyle = window.getComputedStyle(iconEl, ':before');
                var content = computedStyle.getPropertyValue('content');

                // If content is not 'none' or empty, icon is valid
                if (content && content !== 'none' && content !== '""' && content !== "''") {
                    $preview.addClass('valid').removeClass('invalid');
                } else {
                    $preview.addClass('invalid').removeClass('valid');
                }
            }
        }, 100);
    }

    // Bind icon preview to inputs
    $(document).ready(function() {
        $('.icon-input').on('input keyup', function() {
            updateIconPreview(this);
        });

        // Also trigger on modal show for edit
        $('#modalEdit').on('shown.bs.modal', function() {
            updateIconPreview($('#edit_icon')[0]);
        });

        // Reset preview on modal close
        $('#modalTambah').on('hidden.bs.modal', function() {
            $('#icon').val('');
            $('#icon_preview').html('<i class="fas fa-question text-muted"></i>').removeClass('valid invalid');
        });
    });

    // Toggle download text field visibility
    function toggleDownloadText(checkboxId, groupId) {
        var isChecked = $('#' + checkboxId).prop('checked');
        if (isChecked) {
            $('#' + groupId).slideDown();
        } else {
            $('#' + groupId).slideUp();
        }
    }

    // Edit button click handler
    function editInfo(id) {
        var data = infoData[id];
        if (!data) {
            alert('Data tidak ditemukan');
            return;
        }

        // Set form action
        var url = "{{ route('dashboard.internship.info.update', '_id_') }}".replace("_id_", id);
        $("#formEdit").attr("action", url);

        // Fill form fields
        $("#edit_title").val(data.title);
        $("#edit_description").val(data.description);
        $("#edit_icon").val(data.icon);
        $("#edit_is_downloadable").prop("checked", data.is_downloadable);
        $("#edit_download_text").val(data.download_text || '');

        // Show/hide download text field
        if (data.is_downloadable) {
            $('#edit_download_text_group').show();
        } else {
            $('#edit_download_text_group').hide();
        }

        if (data.file_path) {
            $("#current_file").html('File saat ini: ' + data.file_path.split('/').pop());
        } else {
            $("#current_file").html('Belum ada file');
        }

        // Show modal
        $("#modalEdit").modal("show");
    }

    // Delete button click handler
    function deleteInfo(id, title) {
        // Set form action
        var url = "{{ route('dashboard.internship.info.destroy', '_id_') }}".replace("_id_", id);
        $("#formDelete").attr("action", url);

        // Set title
        $("#delete_title").text(title);

        // Show modal
        $("#modalDelete").modal("show");
    }

    // File size validation (max 2MB = 2097152 bytes)
    var maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
    var maxFileSizeMB = 2;

    function validateFileSize(input) {
        var $input = $(input);
        var $formGroup = $input.closest('.form-group');
        
        // Remove existing error message
        $formGroup.find('.file-error-message').remove();
        $input.removeClass('is-invalid');
        
        if (input.files && input.files[0]) {
            var fileSize = input.files[0].size;
            var fileName = input.files[0].name;
            var fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
            
            if (fileSize > maxFileSize) {
                // Show error message
                $input.addClass('is-invalid');
                $formGroup.append(
                    '<div class="file-error-message text-danger mt-2">' +
                    '<i class="fa fa-exclamation-circle"></i> ' +
                    'File "' + fileName + '" terlalu besar (' + fileSizeMB + ' MB). ' +
                    'Maksimal ukuran file adalah ' + maxFileSizeMB + ' MB.' +
                    '</div>'
                );
                
                // Clear the input
                $input.val('');
                
                // Show SweetAlert if available
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar',
                        html: 'File <strong>' + fileName + '</strong> berukuran <strong>' + fileSizeMB + ' MB</strong>.<br>' +
                              'Maksimal ukuran file yang diperbolehkan adalah <strong>' + maxFileSizeMB + ' MB</strong>.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('File "' + fileName + '" terlalu besar (' + fileSizeMB + ' MB). Maksimal ' + maxFileSizeMB + ' MB.');
                }
                
                return false;
            }
        }
        return true;
    }

    // Bind file validation to file inputs
    $(document).ready(function() {
        // Validate on file selection
        $('#file_path, #edit_file_path').on('change', function() {
            validateFileSize(this);
        });
        
        // Validate before form submit (extra safety)
        $('#modalTambah form, #formEdit').on('submit', function(e) {
            var fileInput = $(this).find('input[type="file"]')[0];
            if (fileInput && fileInput.files && fileInput.files[0]) {
                if (fileInput.files[0].size > maxFileSize) {
                    e.preventDefault();
                    validateFileSize(fileInput);
                    return false;
                }
            }
        });
    });
</script>
@endsection