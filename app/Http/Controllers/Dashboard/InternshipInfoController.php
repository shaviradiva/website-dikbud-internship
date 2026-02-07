<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InternshipInfoController extends Controller
{
    protected $info;
    protected $route = 'dashboard.internship.info.';
    protected $view = 'dashboard.pages.internship.info.';

    public function __construct()
    {
        $this->info = new \App\Models\InternshipInfo();
        \Illuminate\Pagination\Paginator::useBootstrap();
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->search;
        $table = $this->info;

        if (!empty($search)) {
            $table = $table->where("title", "like", "%" . $search . "%");
        }
        $table = $table->orderBy("created_at", "ASC")->get();

        // Prepare JSON data for JavaScript
        $infoJson = $table->keyBy('id')->map(function ($row) {
            return [
                'id' => $row->id,
                'title' => $row->title,
                'description' => $row->description,
                'icon' => $row->icon,
                'is_downloadable' => $row->is_downloadable ? true : false,
                'file_path' => $row->file_path,
                'download_text' => $row->download_text,
            ];
        })->toJson();

        return view($this->view . "index", compact('table', 'infoJson'));
    }

    public function create()
    {
        return view($this->view . "create");
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'icon' => 'nullable|string',
            'is_downloadable' => 'nullable',
            'download_text' => 'nullable|string|max:100',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        try {
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'icon' => $request->icon,
                'is_downloadable' => $request->has('is_downloadable') ? true : false,
                'download_text' => $request->download_text,
            ];

            if ($request->hasFile('file_path')) {
                $file = $request->file('file_path');
                $upload = \App\Helpers\UploadHelper::upload_file($file, 'internship_info', ['pdf', 'doc', 'docx']);

                if ($upload["IsError"] == TRUE) {
                    throw new \Exception($upload["Message"]);
                }
                $data['file_path'] = $upload["Path"];
            }

            $this->info->create($data);

            alert()->html('Berhasil', 'Data berhasil ditambahkan', 'success');
            return redirect()->route($this->route . "index");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error($e->getMessage());
            alert()->error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $result = $this->info->find($id);
        if (!$result) {
            alert()->error('Gagal', "Data tidak ditemukan");
            return redirect()->route($this->route . "index");
        }
        return view($this->view . "edit", compact('result'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'icon' => 'nullable|string',
            'download_text' => 'nullable|string|max:100',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        try {
            $result = $this->info->find($id);
            if (!$result) {
                throw new \Exception("Data tidak ditemukan");
            }

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'icon' => $request->icon,
                'is_downloadable' => $request->has('is_downloadable') ? true : false,
                'download_text' => $request->download_text,
            ];

            if ($request->hasFile('file_path')) {
                $file = $request->file('file_path');
                // Standard helper upload
                $upload = \App\Helpers\UploadHelper::upload_file($file, 'internship_info', ['pdf', 'doc', 'docx']);
                if ($upload["IsError"] == TRUE) {
                    throw new \Exception($upload["Message"]);
                }
                $data['file_path'] = $upload["Path"];
            }

            $result->update($data);

            alert()->html('Berhasil', 'Data berhasil diubah', 'success');
            return redirect()->route($this->route . "index");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error($e->getMessage());
            alert()->error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->info->find($id);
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
