<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftar Internship Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #388da8;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border: 1px solid #e0e0e0;
            border-top: none;
        }
        .info-table {
            width: 100%;
            margin: 20px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .info-table tr {
            border-bottom: 1px solid #f0f0f0;
        }
        .info-table tr:last-child {
            border-bottom: none;
        }
        .info-table td {
            padding: 15px;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 40%;
            background: #f8f9fa;
            color: #555;
        }
        .info-table td:last-child {
            color: #333;
        }
        .btn {
            display: inline-block;
            background-color: #388da8;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #2a6b82;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            color: #888;
            font-size: 14px;
        }
        .alert {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎓 Pendaftar Internship Baru</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">Dinas Pendidikan dan Kebudayaan Kota Malang</p>
    </div>
    
    <div class="content">
        <div class="alert">
            <strong>📢 Notifikasi:</strong> Anda menerima pendaftar internship baru yang perlu ditinjau.
        </div>

        <p>Halo Admin,</p>
        <p>Ada pendaftar baru untuk program Internship Dinas Pendidikan dan Kebudayaan Kota Malang. Berikut adalah detail pendaftar:</p>

        <table class="info-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>{{ $applicant->name }}</td>
            </tr>
            <tr>
                <td>NIM/NIS</td>
                <td>{{ $applicant->nim }}</td>
            </tr>
            <tr>
                <td>Asal Institusi</td>
                <td>{{ $applicant->university }}</td>
            </tr>
            <tr>
                <td>Program Studi/Jurusan</td>
                <td>{{ $applicant->major }}</td>
            </tr>
            <tr>
                <td>Semester/Kelas</td>
                <td>{{ $applicant->semester }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td><a href="mailto:{{ $applicant->email }}">{{ $applicant->email }}</a></td>
            </tr>
            <tr>
                <td>Nomor Kontak</td>
                <td>{{ $applicant->phone }}</td>
            </tr>
            <tr>
                <td>Periode Magang</td>
                <td>{{ \Carbon\Carbon::parse($applicant->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($applicant->end_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td>Durasi</td>
                <td>{{ $applicant->duration }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td><span style="background: #ffc107; color: #000; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold;">PENDING</span></td>
            </tr>
            <tr>
                <td>Waktu Pendaftaran</td>
                <td>{{ $applicant->created_at->format('d M Y, H:i') }} WIB</td>
            </tr>
        </table>

        <center>
            <a href="{{ url('/dashboard/internship/applicant') }}" style="display: inline-block; background-color: #388da8; color: #ffffff !important; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold;">Lihat Detail di Admin Panel</a>
        </center>

        <p style="margin-top: 30px; color: #666; font-size: 14px;">
            <strong>Catatan:</strong> Silakan login ke admin panel untuk melihat dokumen persyaratan dan memberikan keputusan terhadap pendaftar ini.
        </p>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem.<br>
        Dinas Pendidikan dan Kebudayaan Kota Malang<br>
        © {{ date('Y') }} All rights reserved.</p>
    </div>
</body>
</html>
