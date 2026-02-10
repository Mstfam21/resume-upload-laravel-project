<?php

namespace App\Http\Controllers\EducationRecord;

use App\Http\Controllers\Controller;
use App\Http\Requests\EducationRecord\StoreEducationRecordRequest;
use App\Http\Requests\EducationRecord\UpdateEducationRecordRequest;
use App\Http\Resources\EducationRecord\EducationRecordResource;
use App\Models\EducationRecord\EducationRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Services\FileService;


class EducationRecordController extends Controller
{

    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return EducationRecordResource::collection(EducationRecord::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEducationRecordRequest $request)
    {
        $educationRecord = EducationRecord::create($request->all());

         if ($request->hasFile('file')) {
            $file = $request->file('file');
            $this->fileService->uploadFile($file, $educationRecord, 'educationRecord');
        }

        return new EducationRecordResource($educationRecord);
    }

    /**
     * Display the specified resource.
     */
    public function show(EducationRecord $educationRecord)
    {
        return new EducationRecordResource($educationRecord);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEducationRecordRequest $request, EducationRecord $educationRecord)
    {
        $educationRecord->update($request->validated());

        if ($request->hasFile('degreeFile')) {
            if ($educationRecord->file) {
                $this->fileService->deleteFile($educationRecord->file);
            }
            $file = $request->file('degreeFile');
            $this->fileService->uploadFile($file, $educationRecord, 'educationRecord');
        }
        
        return new EducationRecordResource($educationRecord);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EducationRecord $educationRecord)
    {
        if ($educationRecord->degreeFile) {
            $educationRecord->degreeFile()->delete();
        }
        $educationRecord->delete();
        return response(status: 204); 
    }
}
