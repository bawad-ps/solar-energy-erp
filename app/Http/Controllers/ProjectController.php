<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::with('customer')
            ->withSum(['invoices as total_invoiced' => fn ($q) => $q->whereIn('status', ['sent', 'paid'])], 'total_amount');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $projects   = $query->latest()->paginate(15)->withQueryString();
        $statusList = Project::STATUS_LABELS;
        $customers  = Customer::orderBy('name')->get(['id', 'name']);

        return view('projects.index', compact('projects', 'statusList', 'customers'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $users     = User::orderBy('name')->get(['id', 'name']);

        return view('projects.create', compact('customers', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id'          => 'required|exists:customers,id',
            'title'                => 'required|string|max:255',
            'description'          => 'nullable|string|max:3000',
            'status'               => 'required|in:' . implode(',', array_keys(Project::STATUS_LABELS)),
            'estimated_kw'         => 'nullable|numeric|min:0',
            'roof_type'            => 'nullable|string|max:100',
            'installation_address' => 'nullable|string|max:500',
            'site_visit_date'      => 'nullable|date',
            'start_date'           => 'nullable|date',
            'notes'                => 'nullable|string|max:3000',
            'assigned_to'          => 'nullable|exists:users,id',
        ]);

        $project = Project::create($validated);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', "Project '{$project->title}' created successfully.");
    }

    public function show(Project $project): View
    {
        $project->load(['customer', 'invoices', 'products', 'assignedUser']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $users     = User::orderBy('name')->get(['id', 'name']);

        return view('projects.edit', compact('project', 'customers', 'users'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id'            => 'required|exists:customers,id',
            'title'                  => 'required|string|max:255',
            'description'            => 'nullable|string|max:3000',
            'status'                 => 'required|in:' . implode(',', array_keys(Project::STATUS_LABELS)),
            'estimated_kw'           => 'nullable|numeric|min:0',
            'actual_kw'              => 'nullable|numeric|min:0',
            'roof_type'              => 'nullable|string|max:100',
            'installation_address'   => 'nullable|string|max:500',
            'site_visit_date'        => 'nullable|date',
            'permit_submitted_date'  => 'nullable|date',
            'permit_approved_date'   => 'nullable|date',
            'start_date'             => 'nullable|date',
            'completion_date'        => 'nullable|date',
            'notes'                  => 'nullable|string|max:3000',
            'assigned_to'            => 'nullable|exists:users,id',
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project removed.');
    }

    /**
     * Advance project to the next status step.
     */
    public function advance(Project $project): RedirectResponse
    {
        $project->advanceStatus();

        return back()->with('success', "Project moved to: {$project->status_label}");
    }
}
