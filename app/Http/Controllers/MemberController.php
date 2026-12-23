<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::all();

        return view('members', compact('members'));
    }

    public function admin()
    {
        $members = Member::all();
        return view('admin-members', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin-members-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // Одиночная картинка обязательна при создании
        ], ['name.required' => 'Укажите имя и фамилию участника.', 'name.max' => 'Сократите имя и фамилию до 255 символов.']);

        $imagePath = $this->storeUpload($request->file('image'), 'members', 'image');

        Member::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'desc' => $validated['desc'] ?? null,
            'image' => $imagePath,
        ]);

        return $this->adminSaved('/admin/members', "Участник добавлен · {$validated['name']}");
    }






    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('admin-members-add', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // При обновлении картинка опциональна
        ], ['name.required' => 'Укажите имя и фамилию участника.', 'name.max' => 'Сократите имя и фамилию до 255 символов.']);

        $previous = $member->image;
        $imagePath = $request->hasFile('image')
            ? $this->storeUpload($request->file('image'), 'members', 'image')
            : $previous;

        $member->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'desc' => $validated['desc'] ?? null,
            'image' => $imagePath,
        ]);

        if ($previous && $previous !== $imagePath) {
            Storage::disk('public')->delete($previous);
        }

        return $this->adminSaved('/admin/members', "Данные участника обновлены · {$validated['name']}");
    }

    /**
     * Удалить участника и его файл картинки
     */
    public function destroy(Member $member)
    {
        // Удаляем файл картинки из storage, если он есть
        if ($member->image && Storage::disk('public')->exists($member->image)) {
            Storage::disk('public')->delete($member->image);
        }

        // Удаляем саму запись из базы
        $member->delete();

        return back()->with('success', 'Участник удалён');
    }
}
