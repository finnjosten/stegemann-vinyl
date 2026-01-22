<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

use App\Models\Media;

class MediaController extends Controller {

    /** Data functions **/

    public function index() {

        // Check if the user has permission to view all media
        $this->checkSinglePermission('media.index');

        // Check if the user is an admin
        $media = Media::all();

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $media
            ]);
        }
        return view('pages.account.media.index', compact('media'));
    }

    public function show($id) {

        // Check if the user has permission to view a specific media
        $this->checkSinglePermission('media.show');

        // Check if the user is an admin
        $media = Media::find($id);

        if (!$media) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Media not found'
                ], 404);
            }
            return redirect()->route('dashboard.media')->with('error', 'Media not found');
        }

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $media
            ]);
        }
        return view('pages.account.media.manage', ['mode' => 'view', 'media' => $media]);
    }






    public function create() {

        // Check if the user has permission to get the page to create media
        $this->checkSinglePermission('media.create');

        return view('pages.account.media.manage', ['mode' => 'add']);
    }

    public function store(Request $request) {

        // Check if the user has permission to create media
        $this->checkSinglePermission('media.store');

        $data = $request->only('upload', 'name');

        $validation = $this->validate($data, [
            "name" => ['nullable', 'string', 'max:255'],
            "upload" => ['required', 'file', 'max:20480'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        $file = $request->file('upload');

        // Get the file type based on mime type
        $file_type = explode('/', $file->getMimeType())[0] ?? null;

        // Store the file in a folder based on its type
        $folder = 'media/' . $file_type;
        $path = $file->store($folder, 'public');

        $media = Media::create([
            'file_name' => $data['name'] ?? $request->file('upload')->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file_type,
            'mime_type' => $request->file('upload')->getMimeType(),
            'size' => $request->file('upload')->getSize(),
        ]);

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Media has been created',
                'data' => $media
            ]);
        }
        return redirect()->route('dashboard.media')->with('success', 'Media has been created');

    }






    public function edit($id) {

        // Check if the user has permission to get the page to update the media
        $this->checkSinglePermission('media.edit');

        $media = Media::find($id);

        if (!$media) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Media not found'
                ], 404);
            }
            return redirect()->route('dashboard.media')->with('error', 'Media not found');
        }

        return view('pages.account.media.manage', ['mode' => 'edit', 'media' => $media]);
    }

    public function update(Request $request, $id) {

        // Check if the user has permission to update the media
        $this->checkSinglePermission('media.update');

        $media = Media::find($id);

        if (!$media) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Media not found'
                ], 404);
            }
            return redirect()->route('dashboard.media')->with('error', 'Media not found');
        }

        $data = $request->only('file_name');

        $validation = $this->validate($data, [
            "file_name" => ['nullable', 'string', 'max:255'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        // update/replace portion
        $media->update([
            'file_name' => $data['file_name'] ?? $media->file_name,
        ]);

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Media has been updated',
                'data' => $media
            ]);
        }
        return redirect()->route('dashboard.media')->with('success', 'Media has been updated');
    }






    public function trash($id) {

        // Check if the user has permission to get the page to delete media
        $this->checkSinglePermission('media.trash');

        $media = Media::find($id);

        if (!$media) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Media not found'
                ], 404);
            }
            return redirect()->route('dashboard.media')->with('error', 'Media not found');
        }

        return view('pages.account.media.manage', ['mode' => 'delete', 'media' => $media]);
    }

    public function destroy($id) {

        // Check if the user has permission to delete media
        $this->checkSinglePermission('media.destroy');

        $media = Media::find($id);

        if (!$media) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Media not found'
                ], 404);
            }
            return redirect()->route('dashboard.media')->with('error', 'Media not found');
        }

        // Delete the local media file
        $disk = Storage::disk('public');
        if ($disk->exists($media->file_path)) {
            $disk->delete($media->file_path);
        }

        // Delete the media record from the database
        $media->delete();

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Media has been deleted'
            ]);
        }
        return redirect()->route('dashboard.media')->with('success', 'Media has been deleted');
    }

}
