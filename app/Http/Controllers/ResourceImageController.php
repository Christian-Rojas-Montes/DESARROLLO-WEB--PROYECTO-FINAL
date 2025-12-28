<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Resource;

class ResourceImageController extends Controller
{
    public function update(Request $request, Resource $resource)
    {
        $request->validate(['image' => 'required|image|max:4096']);
        $dir = $resource->type === 'field' ? 'fields' : 'rooms';
        $path = $request->file('image')->store($dir, 'public');
        $resource->image_url = asset('storage/'.$path);
        $resource->save();
        return back()->with('success','Imagen actualizada');
    }
}

