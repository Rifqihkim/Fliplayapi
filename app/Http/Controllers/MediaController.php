<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('creator')->latest();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        return MediaResource::collection($query->paginate(10));
    }

    public function show(Media $media)
    {
        $media->load('creator');

        return new MediaResource($media);
    }

    public function myCollection()
    {
        $user = auth('api')->user();
        $collection = $user->collections()->with('creator')->get();

        return MediaResource::collection($collection);
    }

    public function addToCollection(Request $request)
    {
        $request->validate([
            'media_id' => 'required|integer|exists:media,id',
        ]);

        $user = auth('api')->user();

        if ($user->collections()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi Anda',
            ], 409);
        }

        $user->collections()->attach($request->media_id);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
        ], 200);
    }

    public function removeFromCollection(Media $media)
    {
        $user = auth('api')->user();
        $user->collections()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi',
        ], 200);
    }
}
