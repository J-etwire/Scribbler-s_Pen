<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    // Show all user history
    public function index()
    {
        $items = History::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('webpages.history', compact('items'));
    }

    // Show single item
    public function show($uuid)
    {
        $item = History::where('uuid', $uuid)->firstOrFail();

        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        return view('webpages.history-item', compact('item'));
    }

    // Delete item
    public function delete($uuid)
    {
        $item = History::where('uuid', $uuid)->firstOrFail();

        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('history.index')->with('success', 'Deleted successfully.');
    }
}
