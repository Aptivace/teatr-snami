<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Spectacle;
use App\Models\SpectaclesMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpectacleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $repertuar = Spectacle::all();
        return view('repertoire', compact('repertuar'));
    }

    public function admin()
    {
        $plays = Spectacle::all();
        return view('admin-spectacles', compact('plays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $members = Member::all();
        return view('admin-spectacles-add', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'desc' => 'required|string',
            'short_desc' => 'nullable|string',
            'age' => 'required|integer|min:0|max:2147483647',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:2147483647',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'members' => 'required|array|min:1',
            'members.*' => 'integer|exists:members,id',
            'director' => 'required|string|max:255',
        ]);

        $imagePaths = [];
        foreach ($request->file('images') as $index => $image) {
            $imagePaths[] = $this->storeUpload($image, 'uploads', "images.$index");
        }

        $newSpectacle = Spectacle::query()->create([
            'name' => $data['name'],
            'desc' => $data['desc'],
            'short_desc' => $data['short_desc'] ?? null,
            'age' => $data['age'],
            'director' => $data['director'],
            'genre' => $data['genre'],
            'duration' => $data['duration'],
            'images' => $imagePaths, // Laravel автоматически сериализует в JSON, если указан $casts
        ])->refresh();

        foreach ($data['members'] as $member) {
            SpectaclesMember::create([
                'spectacle_id' => $newSpectacle->id,
                'member_id' => $member,
            ]);
        }

        return $this->adminSaved('/admin/spectacles', "Спектакль создан · {$data['name']}");
    }

    /**
     * Display the specified resource.
     */
    public function show(Spectacle $play)
    {
        $actors = $play->members;
        $rewards = $play->rewards;
        $afishes = $play->afishes()->where(['status' => 'active'])->orderBy('date')->orderBy('time')->get();

        return view('repertoire-item', compact('play', 'actors', 'rewards', 'afishes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Spectacle $spectacle)
    {
        $members = Member::all();

        return view('admin-spectacles-add', compact('spectacle', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Spectacle $spectacle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'desc' => 'required|string',
            'short_desc' => 'nullable|string',
            'age' => 'required|integer|min:0|max:2147483647',
            'director' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:2147483647',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'order' => 'required|array|min:1',   // итоговый порядок: old:<путь> / new:<индекс>
            'order.*' => 'string',
            'members' => 'required|array|min:1',
            'members.*' => 'integer|exists:members,id',
        ]);

        $currentImages = $spectacle->images ?? [];
        $newFiles = $request->file('images', []);
        $finalImages = [];

        foreach ($validated['order'] as $token) {
            if (str_starts_with($token, 'old:')) {
                $path = substr($token, 4);
                // берём только те пути, которые реально принадлежат этому спектаклю
                if (in_array($path, $currentImages, true) && !in_array($path, $finalImages, true)) {
                    $finalImages[] = $path;
                }
            } elseif (str_starts_with($token, 'new:')) {
                $i = (int) substr($token, 4);
                if (isset($newFiles[$i])) {
                    $image = $newFiles[$i];
                    $finalImages[] = $this->storeUpload($image, 'uploads', "images.$i");
                }
            }
        }

        if (empty($finalImages)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['order' => 'Оставьте хотя бы одно изображение спектакля.']);
        }

        $spectacle->update([
            'name' => $validated['name'],
            'desc' => $validated['desc'],
            'short_desc' => $validated['short_desc'] ?? null,
            'age' => $validated['age'],
            'director' => $validated['director'],
            'genre' => $validated['genre'],
            'duration' => $validated['duration'],
            'images' => $finalImages,
        ]);

        $spectacle->members()->sync($validated['members']);

        // удаляем с диска те старые, которых нет в итоговом списке
        foreach (array_diff($currentImages, $finalImages) as $removed) {
            Storage::disk('public')->delete($removed);
        }

        return $this->adminSaved('/admin/spectacles', "Спектакль обновлён · {$validated['name']}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Spectacle $spectacle)
    {
        // 1. Проверяем, есть ли привязанные картинки, и удаляем их с диска
        if (!empty($spectacle->images) && is_array($spectacle->images)) {
            foreach ($spectacle->images as $imagePath) {
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
        }

        // 2. Удаляем саму запись из базы данных
        $spectacle->delete();

        return back()->with('success', 'Спектакль удалён');
    }
}
