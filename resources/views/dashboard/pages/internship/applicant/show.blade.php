@extends('dashboard.layouts.master')
@section("title", "Detail Applicant ~ DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA MALANG")
@section("title_breadcumb", "Internship Applicants")
@section('css')
@endsection
@section('breadcumb', 'Internship Applicants')
@section('breadcumb_child', 'Detail')
@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="card-title">Data Diri Pendaftar</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Lengkap</th>
                            <td>{{ $result->name }}</td>
                        </tr>
                        <tr>
                            <th>NIM / NIS</th>
                            <td>{{ $result->nim }}</td>
                        </tr>
                        <tr>
                            <th>Asal Kampus / Sekolah</th>
                            <td>{{ $result->university }}</td>
                        </tr>
                        <tr>
                            <th>Jurusan / Prodi</th>
                            <td>{{ $result->major }}</td>
                        </tr>
                        <tr>
                            <th>Semester / Kelas</th>
                            <td>{{ $result->semester }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $result->email }}</td>
                        </tr>
                        <tr>
                            <th>No. Kontak</th>
                            <td>{{ $result->phone }}</td>
                        </tr>
                        <tr>
                            <th>Skill Saat Ini</th>
                            <td>{{ $result->skills }}</td>
                        </tr>
                        <tr>
                            <th>Skill Yang Diharapkan</th>
                            <td>{{ $result->expected_skills }}</td>
                        </tr>
                        <tr>
                            <th>Periode Magang</th>
                            <td>{{ $result->start_date }} s/d {{ $result->end_date }} ({{ $result->duration }})</td>
                        </tr>
                        <tr>
                            <th>Dokumen</th>
                            <td>
                                <a href="{{ Storage::url($result->document_path) }}" target="_blank"
                                    class="btn btn-primary"><i class="fa fa-download"></i> Download Dokumen</a>
                            </td>
                        </tr>
                        <tr>
                            <th>Status saat ini</th>
                            <td>
                                @if($result->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($result->status == 'accepted')
                                    <span class="badge badge-success">Diterima</span>
                                @elseif($result->status == 'rejected')
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Daftar</th>
                            <td>{{ $result->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                    <div class="mt-4">
                        <a href="{{ route('dashboard.internship.applicant.index') }}" class="btn btn-warning"><i
                                class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="card-title">Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.internship.applicant.update', $result->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Ubah Status Pendaftaran:</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ $result->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="accepted" {{ $result->status == 'accepted' ? 'selected' : '' }}>Diterima
                                </option>
                                <option value="rejected" {{ $result->status == 'rejected' ? 'selected' : '' }}>Ditolak
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection