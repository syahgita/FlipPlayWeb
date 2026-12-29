<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCreatorContentRequest;
use App\Http\Requests\UpdateCreatorContentRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class CreatorStudioContentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $contents = Media::query()
            ->where('creator_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return MediaResource::collection($contents);
    }

    public function store(StoreCreatorContentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['creator_id'] = $request->user()->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        unset($data['thumbnail']);

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Media $media): MediaResource|JsonResponse
    {
        $owned = $this->ownedMedia($request, $media->id);

        if (! $owned) {
            return $this->notFound();
        }

        return new MediaResource($owned);
    }

    public function update(UpdateCreatorContentRequest $request, Media $media): MediaResource|JsonResponse
    {
        $owned = $this->ownedMedia($request, $media->id);

        if (! $owned) {
            return $this->notFound();
        }

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($owned->thumbnail_path) {
                Storage::disk('public')->delete($owned->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        unset($data['thumbnail']);
        unset($data['creator_id']);

        $owned->update($data);

        return new MediaResource($owned->fresh());
    }

    public function destroy(Request $request, Media $media): Response|JsonResponse
    {
        $owned = $this->ownedMedia($request, $media->id);

        if (! $owned) {
            return $this->notFound();
        }

        if ($owned->thumbnail_path) {
            Storage::disk('public')->delete($owned->thumbnail_path);
        }

        $owned->delete();

        return response()->noContent();
    }

    private function ownedMedia(Request $request, int $mediaId): ?Media
    {
        return Media::query()
            ->where('creator_id', $request->user()->id)
            ->whereKey($mediaId)
            ->first();
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'message' => 'Konten tidak ditemukan.',
        ], 404);
    }
}
