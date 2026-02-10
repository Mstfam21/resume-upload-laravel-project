<?php

namespace App\Http\Controllers\TeachingRecord;

use App\Http\Controllers\Controller;
use App\Models\TeachingRecord\TeachingRecord;
use App\Http\Resources\TeachingRecord\TeachingRecordResource;
use App\Http\Requests\TeachingRecord\StoreTeachingRecordRequest;
use App\Http\Requests\TeachingRecord\UpdateTeachingRecordRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class TeachingRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return TeachingRecordResource::collection(TeachingRecord::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeachingRecordRequest $request)
    {
        $teachingRecord = TeachingRecord::create($request->validated());

        if ($request->hasFile('recordFile')) {
            $file = $request->file('recordFile');
            $fileName = uniqid() . '.' . $file->extension();
            $basePath = Carbon::parse($teachingRecord->created_at)->format('Y/m/d');
            $path = "$basePath/teachingRecord/$teachingRecord->id";

            Storage::putFileAs($path, $file, $fileName);

            $teachingRecord->recordFile()->create([
                'mime_type' => $file->extension(),
                'size' => $file->getSize() / 1024,
                'path' => "storage/$path/$fileName",
                'type' => 'recordFile'
            ]);
        }
        return new TeachingRecordResource($teachingRecord);
    }

    /**
     * Display the specified resource.
     */
    public function show(TeachingRecord $teachingRecord)
    {
        return new TeachingRecordResource($teachingRecord);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeachingRecordRequest $request, TeachingRecord $teachingRecord)
    {
        $teachingRecord->update($request->validated());

        if ($request->hasFile('recordFile')) {
           $teachingRecord->recordFile()->delete();
        }
        $file = $request->file('recordFile');
        $fileName = uniqid() . '.' . $file->extension();
        $basePath = Carbon::parse($teachingRecord->created_at)->format('Y/m/d');
        $path = "$basePath/teachingRecord/$teachingRecord->id";

        Storage::putFileAs($path, $file, $fileName);

        $teachingRecord->recordFile()->create([
            'mime_type' => $file->extension(),
            'size' => $file->getSize() / 1024,
            'path' => "storage/$path/$fileName",
            'type' => 'recordFile'
        ]);
        
        return new TeachingRecordResource($teachingRecord);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeachingRecord $teachingRecord)
    {
        if ($teachingRecord->recordFile) {
            $teachingRecord->recordFile()->delete();
        }
        $teachingRecord->delete();
        return response(status: 204); 
    }
}
