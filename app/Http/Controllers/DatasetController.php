<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Topik;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DatasetController extends Controller
{
    public function index(Request $request)
    {
        $query = Dataset::with('topik');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' .
                $request->search . '%');
        }

        if ($request->filled('topik_id')) {
            $query->where('topik_id', $request->topik_id);
        }

        $datasets = $query->latest()->get();
        $topiks = Topik::orderBy('nama')->get();

        return view('dataset.index', compact(
            'datasets',
            'topiks'
        ));
    }

    public function create()
    {
        $topiks = Topik::all();

        return view('dataset.create', compact('topiks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:datasets,kode',
            'judul' => 'required|string|max:255',
            'topik_id' => 'required|exists:topiks,id',
        ]);

        Dataset::create($validated);

        return redirect('/dataset')
            ->with('success', 'Dataset berhasil ditambahkan.');
    }

    public function edit(Dataset $dataset)
    {
        $topiks = Topik::all();

        return view('dataset.edit', compact(
            'dataset',
            'topiks'
        ));
    }

    public function update(Request $request, Dataset $dataset)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('datasets', 'kode')->ignore($dataset->id),
            ],
            'judul' => 'required|string|max:255',
            'topik_id' => 'required|exists:topiks,id',
        ]);

        $dataset->update($validated);

        return redirect('/dataset')
            ->with('success', 'Dataset berhasil diubah.');
    }

    public function destroy(Dataset $dataset)
    {
        $dataset->delete();

        return redirect('/dataset')
            ->with('success', 'Dataset berhasil dihapus.');
    }
}