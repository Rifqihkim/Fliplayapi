<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class CreatorMediaController extends Controller
{
    public function index()
    {
        $media = Media::with('creator')
            ->where('user_id', auth('api')->id())
            ->latest()
            ->paginate(10);

        return MediaResource::collection($media);
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth('api')->id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);
        $media->load('creator');

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Media $media)
    {
        if ($media->user_id !== auth('api')->id()) {
            return response()->json(['message' => 'Forbidden. Bukan konten milik Anda.'], 403);
        }

        $media->load('creator');

        return new MediaResource($media);
    }

    public function update(StoreMediaRequest $request, Media $media)
    {
        if ($media->user_id !== auth('api')->id()) {
            return response()->json(['message' => 'Forbidden. Bukan konten milik Anda.'], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail) {
                Storage::disk('public')->delete($media->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);
        $media->load('creator');

        return new MediaResource($media);
    }

    public function destroy(Media $media)
    {
        if ($media->user_id !== auth('api')->id()) {
            return response()->json(['message' => 'Forbidden. Bukan konten milik Anda.'], 403);
        }

        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->delete();

        return response()->json([
            'message' => 'Konten berhasil dihapus dari Creator Studio',
        ], 200);
    }
}
