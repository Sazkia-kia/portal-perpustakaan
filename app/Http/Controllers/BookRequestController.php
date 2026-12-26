<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookRequestController extends Controller
{

    public function index(Request $request)
    {
        $query = BookRequest::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('requester_name', 'like', "%{$search}%")
                    ->orWhere('book_title', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['pending', 'approved', 'rejected'], true)
        ) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        return view('admin.book-requests.index', compact('requests'));
    }

    public function updateStatus(Request $request, BookRequest $bookRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:5000',
        ]);

        $bookRequest->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Status usulan berhasil diperbarui.');
    }

    /**
     * Show the form for editing the specified book request.
     */
    public function edit(BookRequest $bookRequest)
    {
        return view('book_requests.edit', compact('bookRequest'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'requester_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'student_id' => 'required|string|max:50',
            'book_title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'reason' => 'required|string|max:2000',
        ]);

        \App\Models\BookRequest::create($validated);

        return redirect()
            ->route('book-requests.create')
            ->with('success', 'Usulan buku berhasil dikirim. Terima kasih atas kontribusimu!');
    }

    /**
     * Get status label.
     */
    public function getStatusLabel($status)
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => $status,
        };
    }
}
