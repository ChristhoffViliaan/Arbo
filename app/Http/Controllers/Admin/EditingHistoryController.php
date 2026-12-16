<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EditingHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditingHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $editingHistories = EditingHistory::query()
            ->with('user:id,username')
            ->where(function ($query) use ($search): void {
                $query->where('actor_name', 'like', '%' . $search . '%')
                    ->orWhere('action', 'like', '%' . $search . '%')
                    ->orWhere('model_type', 'like', '%' . $search . '%')
                    ->orWhere('record_label', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.editing-history.index', compact('editingHistories', 'search'));
    }
}
