<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index() {
        $authors = Author::with('user')->orderBy('name')->get();
        return view('admin.authors.index', compact('authors'));
    }

    public function create() { return view('admin.authors.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:authors,slug',
            'title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email',
            'twitter' => 'nullable|string|max:100',
            'linkedin' => 'nullable|url',
            'website' => 'nullable|url',
            'photo' => 'nullable|image|max:2048',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageService->upload($request->file('photo'), $data['slug'].'-author');
        }
        Author::create($data);
        return redirect()->route('admin.authors.index')->with('success', 'Author created.');
    }

    public function edit(Author $author) { return view('admin.authors.edit', compact('author')); }

    public function update(Request $request, Author $author)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email',
            'twitter' => 'nullable|string|max:100',
            'linkedin' => 'nullable|url',
            'website' => 'nullable|url',
            'photo' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageService->upload($request->file('photo'), $author->slug.'-author');
        }
        $author->update($data);
        return redirect()->route('admin.authors.index')->with('success', 'Author updated.');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('admin.authors.index')->with('success', 'Author removed.');
    }
}
