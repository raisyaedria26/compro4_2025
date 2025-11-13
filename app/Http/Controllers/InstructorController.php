<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Instructor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instructor = \App\Models\Instructor::orderBy('id', 'DESC')->get();
        return view('admin.instructor.index', compact('instructor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.instructor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validasi = $request->validate([
                'photo' => 'required|image|mimes:png,jpg,jpeg|max:2048',
                'sosmed' => 'required|string',
                'sosmed_urls' => 'required|string',
                'name' => 'required|string',
                'major' => 'required|string',
            ]);

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/instructor', $filename, 'public');
                $validasi['photo'] = $path;
            }

            $sosmed = [];
            if ($request->sosmed) {
                $sosmed = array_map('trim', explode(',', $request->sosmed));
            }
            $validasi['sosmed'] = $sosmed;

            $sosmed_urls = [];
            if ($request->sosmed_urls) {
                $sosmed_urls = array_map('trim', explode(',', $request->sosmed_urls));
            }
            $validasi['sosmed_urls'] = $sosmed_urls;

            //INSERT INTO about () VALUES ()
            \App\Models\Instructor::create($validasi);
            return redirect()->route('instructoradmin.index');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'Something went wrong. ' . $th->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $instructor = Instructor::find($id);
        return view('admin.instructor.edit', compact('instructor'));
    }

    /**
     * Update the specified resource in storage.
     * 
     */
    public function update(Request $request, string $id)
    {
        try {
            $instructor = \App\Models\Instructor::find($id);
            $validasi = $request->validate([
                'photo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
                'sosmed' => 'required|string',
                'sosmed_urls' => 'nullable|string',
                'name' => 'required|string',
                'major' => 'required|string'
            ]);

            if ($request->hasFile('photo')) {
                //Delete foto jika ada fotonya
                if ($instructor->image && Instructor::disk('public')->exists($instructor->photo)) {
                    Instructor::disk('public')->delete($instructor->photo);
                }
                //Upload foto baru
                $file = $request->file('photo');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/instructor', $filename, 'public');
                $validasi['photo'] = $path;
            } else {
                //Jika tidak perlu diganti masih menyimpan foto lama
                $validasi['photo'] = $instructor->photo;
            }

            $sosmed = [];
            if ($request->sosmed) {
                $sosmed = array_map('trim', explode(',', $request->sosmed));
            }
            $validasi['sosmed'] = $sosmed;

            $sosmed_urls = [];
            if ($request->sosmed_urls) {
                $sosmed_urls = array_map('trim', explode(',', $request->sosmed_urls));
            }
            $validasi['sosmed_urls'] = $sosmed_urls;

            $instructor->update($validasi);
            return redirect()->route('instructoradmin.index');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'salah. ' . $th->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $instructor = Instructor::find($id);
        if ($instructor->photo && Storage::disk('public')->exists($instructor->photo)) {
            Storage::disk('public')->delete($instructor->photo);
        }
        $instructor->delete();
        return redirect()->route('instructoradmin.index');
    }
}
