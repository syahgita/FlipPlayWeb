<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'string', 'max:255'],
            'jenis' => ['sometimes', 'string', 'max:100'],
            'is_available' => ['sometimes', 'boolean'],
        ]);
        $query = Media::query();

        if (! empty($filters['search'])) {
            $query->where('judul', 'like', '%'.$filters['search'].'%');
        }

        if (! empty($filters['jenis'])) {
            $query->where('jenis', $filters['jenis']);
        }

        if (array_key_exists('is_available', $filters)) {
            $query->where('is_available', $filters['is_available']);
        }

        return MediaResource::collection($query->latest()->get());
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        unset($data['thumbnail']);

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Media $media): MediaResource
    {
        $media->load('users');

        return new MediaResource($media);
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        unset($data['thumbnail']);

        $media->update($data);

        return new MediaResource($media->fresh());
    }

    public function destroy(Media $media): Response
    {
        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        return response()->noContent();
    }

    public function addToCollection(Request $request, Media $media): MediaResource|JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! $media->is_available) {
            return response()->json([
                'message' => 'Media tidak tersedia di library.',
            ], Response::HTTP_CONFLICT);
        }

        if ($user->media()->whereKey($media->getKey())->exists()) {
            return response()->json([
                'message' => 'Media sudah ada dalam koleksi pengguna ini.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $user->media()->attach($media->id);
        $media->load('users');

        return new MediaResource($media);
    }

    public function removeFromCollection(Request $request, Media $media): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! $user->media()->whereKey($media->getKey())->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi pengguna ini.',
            ], Response::HTTP_NOT_FOUND);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ]);
    }

    public function userCollection(Request $request, User $user): AnonymousResourceCollection|JsonResponse
    {
        $authUser = $request->user();

        if (! $authUser instanceof User || $authUser->id !== $user->id) {
            return response()->json([
                'message' => 'Forbidden: hanya bisa melihat koleksi sendiri.',
            ], 403);
        }

        return MediaResource::collection($user->media);
    }
}
