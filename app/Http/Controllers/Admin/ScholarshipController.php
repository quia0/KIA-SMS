<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index() {
        $scholarships = Scholarship::withCount('applications')->latest()->paginate(15);
        return view('admin.scholarships.index', compact('scholarships'));
    }
    public function create() {
        return view('admin.scholarships.create');
    }
    public function store(Request $request) {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'provider'    => 'required',
            'min_gpa'     => 'required|numeric',
            'slots'       => 'required|integer',
            'deadline'    => 'required|date',
            'status'      => 'required|in:open,closed',
        ]);
        Scholarship::create($request->all());
        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship created!');
    }
    public function edit(Scholarship $scholarship) {
        return view('admin.scholarships.edit', compact('scholarship'));
    }
    public function update(Request $request, Scholarship $scholarship) {
        $scholarship->update($request->all());
        return redirect()->route('admin.scholarships.index')->with('success', 'Updated!');
    }
    public function destroy(Scholarship $scholarship) {
        $scholarship->delete();
        return redirect()->route('admin.scholarships.index')->with('success', 'Deleted!');
    }
}
