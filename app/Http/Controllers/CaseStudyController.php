<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Str;


class CaseStudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cases = CaseStudy::latest()->paginate(10);
        return view('admin.case-studies.index', compact('cases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.case-studies.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function caseStudyStore(Request $request){
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'featured_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4|max:20000',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',

        ]);

        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] =
                $request->file('featured_image')->store('case-studies/images', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] =
                $request->file('video')->store('case-studies/videos', 'public');
        }

        $case = CaseStudy::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                CaseStudyImage::create([
                    'case_study_id' => $case->id,
                    'image' => $image->store('case-studies/gallery', 'public'),
                ]);
            }
        }

        return redirect()->route('case-studies.index')
            ->with('success', 'Case study created successfully');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'featured_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4|max:20000',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',

        ]);

        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] =
                $request->file('featured_image')->store('case-studies/images', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] =
                $request->file('video')->store('case-studies/videos', 'public');
        }

        $case = CaseStudy::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                CaseStudyImage::create([
                    'case_study_id' => $case->id,
                    'image' => $image->store('case-studies/gallery', 'public'),
                ]);
            }
        }

        return redirect()->route('case-studies.index')
            ->with('success', 'Case study created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(CaseStudy $caseStudy)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CaseStudy $caseStudy)
    {
        return view('admin.case-studies.edit', compact('caseStudy'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CaseStudy $caseStudy)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'featured_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4|max:20000',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',

        ]);

        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('featured_image')) {
            Storage::disk('public')->delete($caseStudy->featured_image);
            $data['featured_image'] =
                $request->file('featured_image')->store('case-studies/images', 'public');
        }

        if ($request->hasFile('video')) {
            Storage::disk('public')->delete($caseStudy->video);
            $data['video'] =
                $request->file('video')->store('case-studies/videos', 'public');
        }

        $caseStudy->update($data);

        return redirect()->route('case-studies.index')
            ->with('success', 'Case study updated');
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CaseStudy $caseStudy)
    {
        Storage::disk('public')->delete([
            $caseStudy->featured_image,
            $caseStudy->video,
        ]);

        foreach ($caseStudy->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $caseStudy->delete();

        return back()->with('success', 'Case study deleted');

    }
}
