<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\MusicResource;
use App\Models\Category;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MusicController extends Controller
{
    public function index(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): JsonResponse
    {
        return $this->listing($request, $catalogue, $files, false);
    }

    public function search(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): JsonResponse
    {
        return $this->listing($request, $catalogue, $files, true);
    }

    public function show(string $slug, PublicMusicCatalogue $catalogue, MidiFileService $files): JsonResponse
    {
        $music = $catalogue->query()->where('slug', $slug)->first();

        if (! $music || ! $catalogue->isAvailable($music, $files)) {
            return $this->notFound();
        }

        return response()->json([
            'success' => true,
            'data' => (new MusicResource($music))->resolve(request()),
            'meta' => [],
        ]);
    }

    private function listing(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files, bool $searchRequired): JsonResponse
    {
        $rules = [
            'q' => [$searchRequired ? 'required' : 'nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'category' => ['nullable', 'string', 'max:180', Rule::exists('categories', 'slug')->where('is_active', true)],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', 'distinct', 'max:180', Rule::exists('categories', 'slug')->where('is_active', true)],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
        $validator = Validator::make($request->query(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'The supplied query parameters are invalid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $filters = $validator->validated();
        $query = $catalogue->query()
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $term = trim($term);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['language'] ?? null, fn ($query, string $language) => $query->where('language', $language))
            ->when(($filters['categories'] ?? []) !== [] || ($filters['category'] ?? null), function ($query) use ($filters): void {
                $slugs = array_unique(array_merge($filters['categories'] ?? [], isset($filters['category']) ? [$filters['category']] : []));
                $ids = Category::query()->whereIn('slug', $slugs)->where('is_active', true)->get()->flatMap(fn (Category $category) => $category->descendantIds())->unique();
                $query->whereHas('categories', fn ($category) => $category->whereIn('categories.id', $ids)->where('is_active', true));
            });

        $perPage = (int) ($filters['per_page'] ?? 12);
        $page = (int) ($filters['page'] ?? 1);
        $paginator = $catalogue->paginateAvailable($query, $files, $perPage, $page, $request->url(), $request->query());

        return response()->json([
            'success' => true,
            'data' => MusicResource::collection($paginator->getCollection())->resolve($request),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url(max(1, $paginator->lastPage())),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
        ]);
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Music not found.',
            'errors' => [],
        ], 404);
    }
}
