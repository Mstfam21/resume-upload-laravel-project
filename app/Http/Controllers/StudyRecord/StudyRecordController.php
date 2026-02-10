<?php

namespace App\Http\Controllers\StudyRecord;

use App\Http\Controllers\Controller;
use App\Models\StudyRecord\StudyRecord;
use App\Http\Resources\StudyRecord\StudyRecordResource;
use App\Http\Requests\StudyRecord\StoreStudyRecordRequest;
use App\Http\Requests\StudyRecord\UpdateStudyRecordRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class StudyRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return StudyRecordResource::collection(StudyRecord::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudyRecordRequest $request)
    {
        $studyRecord = StudyRecord::create($request->validated());

        if ($request->hasFile('recordFile')) {
            $file = $request->file('recordFile');
            $fileName = uniqid() . '.' . $file->extension();
            $basePath = Carbon::parse($studyRecord->created_at)->format('Y/m/d');
            $path = "$basePath/studyRecord/$studyRecord->id";

            Storage::putFileAs($path, $file, $fileName);

            $studyRecord->recordFile()->create([
                'mime_type' => $file->extension(),
                'size' => $file->getSize() / 1024,
                'path' => "storage/$path/$fileName",
                'type' => 'recordFile'
            ]);
        }
        return new StudyRecordResource($studyRecord);
    }

    /**
     * Display the specified resource.
     */
    public function show(StudyRecord $studyRecord)
    {
        return new StudyRecordResource($studyRecord);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudyRecordRequest $request, StudyRecord $studyRecord)
    {
        $studyRecord->update($request->validated());

        if ($request->hasFile('recordFile')) {
           $studyRecord->recordFile()->delete();
        }
        $file = $request->file('recordFile');
        $fileName = uniqid() . '.' . $file->extension();
        $basePath = Carbon::parse($studyRecord->created_at)->format('Y/m/d');
        $path = "$basePath/studyRecord/$studyRecord->id";

        Storage::putFileAs($path, $file, $fileName);

        $studyRecord->recordFile()->create([
            'mime_type' => $file->extension(),
            'size' => $file->getSize() / 1024,
            'path' => "storage/$path/$fileName",
            'type' => 'recordFile'
        ]);
        
        return new StudyRecordResource($studyRecord);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudyRecord $studyRecord)
    {
        if ($studyRecord->recordFile) {
            $studyRecord->recordFile()->delete();
        }
        $studyRecord->delete();
        return response(status: 204); 
    }
}
