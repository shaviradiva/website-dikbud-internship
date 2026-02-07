<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InternshipApplicantController extends Controller
{
    protected $applicant;
    protected $route = 'dashboard.internship.applicant.';
    protected $view = 'dashboard.pages.internship.applicant.';

    public function __construct()
    {
        $this->applicant = new \App\Models\InternshipApplicant();
        \Illuminate\Pagination\Paginator::useBootstrap();
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->search;
        $table = $this->applicant;

        if (!empty($search)) {
            $table = $table->where("name", "like", "%" . $search . "%")
                ->orWhere("nim", "like", "%" . $search . "%")
                ->orWhere("university", "like", "%" . $search . "%");
        }
        $table = $table->orderBy("created_at", "DESC");
        $table = $table->paginate(10)->withQueryString();

        // Prepare JSON data for JavaScript
        $applicantsJson = $table->keyBy('id')->map(function ($row) {
            return [
                'id' => $row->id,
                'name' => $row->name,
                'nim' => $row->nim,
                'university' => $row->university,
                'major' => $row->major,
                'semester' => $row->semester,
                'email' => $row->email,
                'phone' => $row->phone,
                'skills' => $row->skills,
                'expected_skills' => $row->expected_skills,
                'start_date' => $row->start_date ? $row->start_date->format('d M Y') : '-',
                'end_date' => $row->end_date ? $row->end_date->format('d M Y') : '-',
                'duration' => $row->duration,
                'document_path' => $row->document_path,
                'document_url' => $row->document_path ? \Storage::url($row->document_path) : null,
                'status' => $row->status,
                'created_at' => $row->created_at->format('d M Y H:i'),
            ];
        })->toJson();

        return view($this->view . "index", compact('table', 'applicantsJson'));
    }

    public function show($id)
    {
        $result = $this->applicant->find($id);
        if (!$result) {
            alert()->error('Gagal', "Data tidak ditemukan");
            return redirect()->route($this->route . "index");
        }
        return view($this->view . "show", compact('result'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        // Validate status input
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        try {
            $result = $this->applicant->find($id);
            if (!$result) {
                throw new \Exception("Data tidak ditemukan");
            }

            $result->update(['status' => $request->status]);
            alert()->html('Berhasil', 'Status berhasil diubah', 'success');

            return redirect()->route($this->route . "index");
        } catch (\Throwable $e) {
            alert()->error('Gagal', $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->applicant->find($id);
            if ($result) {
                $result->delete();
                alert()->html('Berhasil', 'Data berhasil dihapus', 'success');
            }
            return redirect()->route($this->route . "index");
        } catch (\Throwable $e) {
            alert()->error('Gagal', $e->getMessage());
            return redirect()->route($this->route . "index");
        }
    }
}
