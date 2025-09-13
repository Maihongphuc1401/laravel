<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topic;

class TopicController extends Controller
{
    public function index()
    {
        $list = Topic::paginate(5);
        return view('backend.topic.index', ['list' => $list]);
    }

    public function create()
    {
        return view('backend.topic.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'status' => 'nullable|boolean',
        ]);

        Topic::create($request->only(['name', 'slug', 'status']));

        return redirect()->route('topic.index')->with('success', 'Chủ đề đã được tạo.');
    }

    public function edit(string $id)
    {
        $topic = Topic::findOrFail($id);
        return view('backend.topic.edit', ['topic' => $topic]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'status' => 'nullable|boolean',
        ]);

        $topic = Topic::findOrFail($id);
        $topic->update($request->only(['name', 'slug', 'status']));

        return redirect()->route('topic.index')->with('success', 'Chủ đề đã được cập nhật.');
    }

    public function destroy(string $id)
    {
        $topic = Topic::findOrFail($id);
        $topic->delete();

        return redirect()->route('topic.index')->with('success', 'Chủ đề đã được xóa.');
    }

    public function status(string $id)
    {
        $topic = Topic::findOrFail($id);
        $topic->status = !$topic->status;
        $topic->save();

        return redirect()->route('topic.index')->with('success', 'Trạng thái chủ đề đã được thay đổi.');
    }

    public function trash()
    {
        $trashed = Topic::onlyTrashed()->paginate(5);
        return view('backend.topic.trash', ['trashed' => $trashed]);
    }

    public function restore(string $id)
    {
        $topic = Topic::onlyTrashed()->findOrFail($id);
        $topic->restore();

        return redirect()->route('topic.trash')->with('success', 'Chủ đề đã được phục hồi.');
    }

    public function delete(string $id)
    {
        $topic = Topic::onlyTrashed()->findOrFail($id);
        $topic->forceDelete();

        return redirect()->route('topic.trash')->with('success', 'Chủ đề đã bị xóa vĩnh viễn.');
    }
}
