<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.study-programs.index', [
            'studyPrograms' => StudyProgram::query()->latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'program' => new StudyProgram(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
        ]);

        $validated['slug'] = SlugGenerator::unique(StudyProgram::class, $validated['name']);
        StudyProgram::create($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'program' => $studyProgram,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
        ]);

        $validated['slug'] = SlugGenerator::unique(StudyProgram::class, $validated['name'], $studyProgram->id);
        $studyProgram->update($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
