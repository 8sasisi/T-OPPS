<?php

namespace App\Http\Controllers;

use App\Models\HealthEducationContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HealthEducationController extends Controller
{
    private const CATEGORIES = [
        'disease' => 'Disease',
        'nutrition' => 'Nutrition',
        'maternity' => 'Maternity',
        'lifestyle' => 'Lifestyle',
    ];

    public function index(): View
    {
        $category = request('category', 'all');
        $category = $category === 'all' || array_key_exists($category, self::CATEGORIES) ? $category : 'all';
        $search = trim((string) request('q', ''));

        $contents = HealthEducationContent::query()
            ->published()
            ->when($category !== 'all' && array_key_exists($category, self::CATEGORIES), function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';

                $query->where(function ($nested) use ($like) {
                    $nested->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('body', 'like', $like);
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->get();

        return view('patient.education.index', [
            'contents' => $contents,
            'categories' => self::CATEGORIES,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function manage(): View
    {
        $contents = HealthEducationContent::query()
            ->latest('id')
            ->paginate(10);

        return view('receptionist.health-education.index', [
            'contents' => $contents,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:disease,nutrition,maternity,lifestyle'],
            'summary' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $isPublished = $request->boolean('is_published');
        $imagePath = $request->file('image')?->store('health-education', 'public');

        HealthEducationContent::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'summary' => $data['summary'] ?? null,
            'body' => $data['body'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'created_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('receptionist.health-education.index')
            ->with('success', 'Health education content created successfully.');
    }

    public function edit(HealthEducationContent $healthEducationContent): View
    {
        return view('receptionist.health-education.edit', [
            'content' => $healthEducationContent,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(Request $request, HealthEducationContent $healthEducationContent): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:disease,nutrition,maternity,lifestyle'],
            'summary' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $isPublished = $request->boolean('is_published');
        $imagePath = $healthEducationContent->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $request->file('image')->store('health-education', 'public');
        }

        $healthEducationContent->fill([
            'title' => $data['title'],
            'category' => $data['category'],
            'summary' => $data['summary'] ?? null,
            'body' => $data['body'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($healthEducationContent->published_at ?? now()) : null,
        ])->save();

        return redirect()
            ->route('receptionist.health-education.index')
            ->with('success', 'Health education content updated successfully.');
    }

    public function destroy(HealthEducationContent $healthEducationContent): RedirectResponse
    {
        if ($healthEducationContent->image_path) {
            Storage::disk('public')->delete($healthEducationContent->image_path);
        }

        $healthEducationContent->delete();

        return redirect()
            ->route('receptionist.health-education.index')
            ->with('success', 'Health education content deleted successfully.');
    }
}
