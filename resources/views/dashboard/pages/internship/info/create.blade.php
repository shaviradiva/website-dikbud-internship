@extends('dashboard.layouts.master')
@section("title", "Create Internship Info ~ DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA MALANG")
@section("title_breadcumb", "Internship Info")
@section('css')
@endsection
@section('breadcumb', 'Internship Info')
@section('breadcumb_child', 'Create')
@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card m-b-30">
                <div class="card-body">
                    <form action="{{ route('dashboard.internship.info.store') }}" method="POST" autocomplete="off"
                        onsubmit="confirm('Apakah anda yakin ingin mengirim data ini?')" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">Judul <span class="text-danger">*</span></label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="title" placeholder="Judul Info"
                                            value="{{ old('title') }}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">Deskripsi <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" name="description" rows="5"
                                            required>{{ old('description') }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">Icon Class (FontAwesome)</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="icon" placeholder="fas fa-book"
                                            value="{{ old('icon') }}">
                                        <small class="text-muted">Contoh: fas fa-book, fas fa-user, dll.</small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">Downloadable?</label>
                                    <div class="col-md-10">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_downloadable"
                                                id="is_downloadable" {{ old('is_downloadable') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_downloadable">
                                                Ya, sertakan file download (Guide Book, dll)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <label class="col-md-2 col-form-label">File</label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" name="file_path" accept=".pdf,.doc,.docx">
                                        <small class="text-muted">Hanya jika Downloadable dicentang.</small>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <a href="{{ route('dashboard.internship.info.index') }}" class="btn btn-warning"><i
                                        class="fa fa-arrow-left"></i> Kembali</a>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection