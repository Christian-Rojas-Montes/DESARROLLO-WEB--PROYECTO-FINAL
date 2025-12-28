<?php

namespace App\Http\Controllers;

use App\Models\Resource as Field;
use App\Http\Requests\StoreFieldRequest;
use App\Http\Requests\UpdateFieldRequest;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::where('type','field')->orderBy('name')->paginate(12);
        return view('field.index', compact('fields'));
    }

    public function create()
    {
        return view('field.create');
    }

    public function store(StoreFieldRequest $request)
    {
        $data = $request->validated();
        $data['type'] = 'field';
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('fields', 'public');
            $data['image_url'] = asset('storage/'.$path);
        }
        Field::create($data);
        return redirect()->route('fields.index')->with('success','Cancha creada');
    }

    public function edit(Field $field)
    {
        return view('field.edit', compact('field'));
    }

    public function update(UpdateFieldRequest $request, Field $field)
    {
        $upd = $request->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('fields', 'public');
            $upd['image_url'] = asset('storage/'.$path);
        }
        $field->update($upd);
        return redirect()->route('fields.index')->with('success','Cancha actualizada');
    }

    public function destroy(Field $field)
    {
        $field->delete();
        return redirect()->route('fields.index')->with('success','Cancha eliminada');
    }
}
