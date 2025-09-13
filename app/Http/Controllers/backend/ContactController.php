<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $list = Contact::paginate(5);
        return view('backend.contact.index', ['list' => $list]);
    }

    public function create()
    {
        return view('backend.contact.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Contact::create($request->all());

        return redirect()->route('contact.index')->with('success', 'Contact đã được tạo.');
    }

    public function edit(string $id)
    {
        $contact = Contact::findOrFail($id);
        return view('backend.contact.edit', ['contact' => $contact]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update($request->all());

        return redirect()->route('contact.index')->with('success', 'Contact đã được cập nhật.');
    }

    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contact.index')->with('success', 'Contact đã được xóa.');
    }

    public function status(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->status = !$contact->status;
        $contact->save();

        return redirect()->route('contact.index')->with('success', 'Trạng thái contact đã được thay đổi.');
    }

    public function trash()
    {
        $trashed = Contact::onlyTrashed()->paginate(5);
        return view('backend.contact.trash', ['trashed' => $trashed]);
    }

    public function restore(string $id)
    {
        $contact = Contact::onlyTrashed()->findOrFail($id);
        $contact->restore();

        return redirect()->route('contact.trash')->with('success', 'Contact đã được phục hồi.');
    }

    public function forceDelete(string $id)
    {
        $contact = Contact::onlyTrashed()->findOrFail($id);
        $contact->forceDelete();

        return redirect()->route('contact.trash')->with('success', 'Contact đã bị xóa vĩnh viễn.');
    }
}
