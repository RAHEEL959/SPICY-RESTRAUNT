<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Branch, Table};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('tables')->latest()->paginate(20);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('branches', 'public');
        }

        Branch::create($validated);
        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully');
    }

    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($branch->image) Storage::disk('public')->delete($branch->image);
            $validated['image'] = $request->file('image')->store('branches', 'public');
        }

        $branch->update($validated);
        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully');
    }

    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        if ($branch->image) Storage::disk('public')->delete($branch->image);
        $branch->delete();
        return back()->with('success', 'Branch deleted successfully');
    }

    public function tables($id)
    {
        $branch = Branch::with('tables')->findOrFail($id);
        return view('admin.branches.tables', compact('branch'));
    }

    public function storeTable(Request $request, $id)
    {
        $validated = $request->validate([
            'table_number' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'type' => 'required|in:Regular,VIP,Outdoor'
        ]);

        $validated['branch_id'] = $id;
        Table::create($validated);
        return back()->with('success', 'Table added successfully');
    }

    public function destroyTable($branchId, $tableId)
    {
        Table::where('branch_id', $branchId)->where('id', $tableId)->delete();
        return back()->with('success', 'Table deleted successfully');
    }
}
