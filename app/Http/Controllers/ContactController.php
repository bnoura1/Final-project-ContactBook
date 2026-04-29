<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // عرض قائمة جهات الاتصال
    public function index()
    {
        $contacts = Contact::all();
        return view('contacts.index', compact('contacts'));
    }

    // عرض صفحة إضافة جهة اتصال جديدة
    public function create()
    {
        return view('contacts.create');
    }

    // تخزين البيانات الجديدة في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email'
        ]);

        Contact::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return redirect('/contacts')->with('success', 'تمت الإضافة بنجاح');
    }

    // عرض صفحة التعديل لجهة اتصال معينة
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }

    // تحديث البيانات في قاعدة البيانات
    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email'
        ]);

        $contact->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return redirect('/contacts')->with('success', 'تم التحديث بنجاح');
    }

    // حذف جهة اتصال
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect('/contacts')->with('success', 'تم الحذف بنجاح');
    }
}

