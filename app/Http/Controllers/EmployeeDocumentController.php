<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function index(Employee $employee)
    {
        $this->authorize('viewAny', [EmployeeDocument::class, $employee]);
        
        $documents = $employee->documents()->latest()->get();
        return view('employees.documents.index', compact('employee', 'documents'));
    }

    public function create(Employee $employee)
    {
        $this->authorize('create', [EmployeeDocument::class, $employee]);
        return view('employees.documents.create', compact('employee'));
    }

    public function store(Request $request, Employee $employee)
    {
        $this->authorize('create', [EmployeeDocument::class, $employee]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:resume,contract,id_proof,certificate,policy,performance_review,other'],
            'file' => ['required', 'file', 'max:10240'], // 10MB
            'description' => ['nullable', 'string'],
            'expiry_date' => ['nullable', 'date'],
            'is_confidential' => ['boolean'],
        ]);

        $file = $request->file('file');
        $path = $file->store('employee-documents/' . $employee->id, 'public');

        EmployeeDocument::create([
            'employee_id' => $employee->id,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'is_confidential' => $validated['is_confidential'] ?? false,
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('employees.documents.index', $employee)
            ->with('success', 'Document uploaded successfully.');
    }

    public function show(Employee $employee, EmployeeDocument $document)
    {
        $this->authorize('view', [$document, $employee]);
        return response()->file(storage_path('app/public/' . $document->file_path));
    }

    public function destroy(Employee $employee, EmployeeDocument $document)
    {
        $this->authorize('delete', [$document, $employee]);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('employees.documents.index', $employee)
            ->with('success', 'Document deleted successfully.');
    }
}
