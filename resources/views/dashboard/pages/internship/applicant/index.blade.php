@extends('dashboard.layouts.master')
@section("title", "Pendaftar Internship ~ DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA MALANG")
@section("title_breadcumb", "Pendaftar Internship")
@section('css')
<style>
    .badge-status {
        font-size: 12px;
        padding: 6px 12px;
    }

    .detail-row {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #555;
    }

    .detail-value {
        color: #333;
    }

    .action-buttons .btn {
        margin: 2px;
    }

    .thead-custom {
        background-color: #388DA8;
        color: #fff;
    }
</style>
@endsection
@section("breadcumb", "Pendaftar Internship")
@section("content")
<div class="row">
    <div class="col-xl-12">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-lg-12">
                        <form action="" method="GET" class="form-inline">
                            <input type="text" name="search" class="form-control mr-2"
                                placeholder="Cari Nama/NIM/Kampus..." value="{{ request()->search }}">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                            <a href="{{route('dashboard.internship.applicant.index')}}" class="btn btn-warning ml-2"><i
                                    class="fa fa-sync"></i> Refresh</a>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="thead-custom">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Lengkap</th>
                                        <th>NIM/NIS</th>
                                        <th>Asal Kampus/Sekolah</th>
                                        <th>Program Studi/Jurusan</th>
                                        <th width="100">Status</th>
                                        <th width="180">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($table as $index => $row)
                                    <tr>
                                        <td>{{$table->firstItem() + $index}}</td>
                                        <td>{{$row->name}}</td>
                                        <td>{{$row->nim}}</td>
                                        <td>{{$row->university}}</td>
                                        <td>{{$row->major}}</td>
                                        <td>
                                            @if($row->status == 'pending')
                                            <span class="badge badge-warning badge-status">Pending</span>
                                            @elseif($row->status == 'accepted')
                                            <span class="badge badge-success badge-status">Diterima</span>
                                            @elseif($row->status == 'rejected')
                                            <span class="badge badge-danger badge-status">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="action-buttons">
                                            <button type="button" class="btn btn-info btn-sm btn-detail" onclick="showDetail({{ $row->id }})" title="Lihat Detail & Edit Status">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm btn-delete" onclick="confirmDelete({{ $row->id }}, '{{ addslashes($row->name) }}')" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fa fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                            Belum ada pendaftar internship
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {!!$table->links()!!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail + Edit Status -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formStatus" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background-color: #388DA8; color: #fff;">
                    <h5 class="modal-title"><i class="fa fa-user"></i> Detail Pendaftar</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-row">
                                <div class="detail-label">Nama Lengkap</div>
                                <div class="detail-value" id="detail_name">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">NIM/NIS</div>
                                <div class="detail-value" id="detail_nim">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Asal Perguruan Tinggi/Sekolah</div>
                                <div class="detail-value" id="detail_university">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Program Studi/Jurusan</div>
                                <div class="detail-value" id="detail_major">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Semester</div>
                                <div class="detail-value" id="detail_semester">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Email</div>
                                <div class="detail-value" id="detail_email">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Nomor Kontak</div>
                                <div class="detail-value" id="detail_phone">-</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-row">
                                <div class="detail-label">Pengetahuan/Keterampilan yang Dimiliki</div>
                                <div class="detail-value" id="detail_skills">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Pengetahuan/Keterampilan yang Ingin Didapat</div>
                                <div class="detail-value" id="detail_expected_skills">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Periode Pelaksanaan Magang</div>
                                <div class="detail-value" id="detail_period">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Durasi Magang</div>
                                <div class="detail-value" id="detail_duration">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Dokumen Persyaratan</div>
                                <div class="detail-value" id="detail_document">-</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Tanggal Mendaftar</div>
                                <div class="detail-value" id="detail_created">-</div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_status" class="font-weight-bold">Status Pendaftaran</label>
                                <select class="form-control" id="edit_status" name="status" required>
                                    <option value="pending">Pending</option>
                                    <option value="accepted">Diterima</option>
                                    <option value="rejected">Ditolak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-hidden="true">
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
                    <p class="text-muted">Apakah Anda yakin ingin menghapus pendaftar:<br><strong id="delete_name"></strong>?</p>
                    <p class="text-danger small">Tindakan ini tidak dapat dibatalkan!</p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section("script")
<script>
    // Data dari controller
    var applicantsData = {!! $applicantsJson !!};

    function showDetail(id) {
        var data = applicantsData[id];
        if (!data) {
            alert('Data tidak ditemukan');
            return;
        }

        // Set form action for status update
        var url = "{{ route('dashboard.internship.applicant.update', '_id_') }}".replace("_id_", id);
        $('#formStatus').attr('action', url);

        // Fill detail fields
        $('#detail_name').text(data.name || '-');
        $('#detail_nim').text(data.nim || '-');
        $('#detail_university').text(data.university || '-');
        $('#detail_major').text(data.major || '-');
        $('#detail_semester').text(data.semester || '-');
        $('#detail_email').text(data.email || '-');
        $('#detail_phone').text(data.phone || '-');
        $('#detail_skills').text(data.skills || '-');
        $('#detail_expected_skills').text(data.expected_skills || '-');
        $('#detail_period').text(data.start_date + ' s/d ' + data.end_date);
        $('#detail_duration').text(data.duration || '-');
        $('#detail_created').text(data.created_at || '-');

        // Document
        if (data.document_url) {
            $('#detail_document').html('<a href="' + data.document_url + '" target="_blank" class="btn btn-sm btn-info"><i class="fa fa-download"></i> Download Dokumen</a>');
        } else {
            $('#detail_document').text('Tidak ada dokumen');
        }

        // Set current status in dropdown
        $('#edit_status').val(data.status);

        $('#modalDetail').modal('show');
    }

    function confirmDelete(id, name) {
        $('#delete_name').text(name);
        var url = "{{ route('dashboard.internship.applicant.destroy', '_id_') }}".replace("_id_", id);
        $('#formDelete').attr('action', url);
        $('#modalDelete').modal('show');
    }
</script>
@endsection