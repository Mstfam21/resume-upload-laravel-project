<?php

namespace App\Http\Controllers\Resume;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resume\StoreResumeRequest;
use App\Http\Requests\Resume\UpdateResumeRequest;
use App\Http\Resources\Resume\ResumeResource;
use App\Models\Resume\Resume;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ResumeResource::collection(Resume::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreResumeRequest $request)
    {
        return new ResumeResource(Resume::create($request->validated()));
    }

    /**
     * Display the specified resource.
     */
    public function show(Resume $resume)
    {
        return new ResumeResource($resume);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateResumeRequest $request, Resume $resume)
    {
        $resume->update($request->validated());
        return new ResumeResource($resume);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resume $resume)
    {
        $resume->educationRecords->delete();
        $resume->teachingRecords->delete();
        $resume->studyRecords->delete();
        $resume->compilationTranslationRecords->delete();
        $resume->delete();
        return response(status: 204); 
    }
}
