<?php

namespace App\Http\Controllers\CompileTranslationRecord;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompileTranslationRecord\StoreCompileTranslationRecordRequest;
use App\Http\Requests\CompileTranslationRecord\UpdateCompileTranslationRecordRequest;
use App\Http\Resources\CompileTranslationRecord\CompileTranslationRecordResource;
use App\Models\CompileTranslationRecord\CompileTranslationRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Services\FileService;


class CompileTranslationRecordController extends Controller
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
        return CompileTranslationRecordResource::collection(CompileTranslationRecord::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompileTranslationRecordRequest $request)
    {
        $compileTranslationRecord = CompileTranslationRecord::create($request->validated());

        if ($request->hasFile('lectureFile')) {
            $file = $request->file('lectureFile');
            $this->fileService->uploadFile($file, $compileTranslationRecord, 'compileTranslationRecord');
        }

        return new CompileTranslationRecordResource($compileTranslationRecord);
    }

    /**
     * Display the specified resource.
     */
    public function show(CompileTranslationRecord $compileTranslationRecord)
    {
        return new CompileTranslationRecordResource($compileTranslationRecord);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompileTranslationRecordRequest $request, CompileTranslationRecord $compileTranslationRecord)
    {
        $compileTranslationRecord->update($request->validated());


        if ($request->hasFile('lectureFile')) {
            if ($compileTranslationRecord->file) {
                $this->fileService->deleteFile($compileTranslationRecord->file);
            }
            $file = $request->file('lectureFile');
            $this->fileService->uploadFile($file, $compileTranslationRecord, 'compileTranslationRecord');
        }
        
        return new CompileTranslationRecordResource($compileTranslationRecord);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CompileTranslationRecord $compileTranslationRecord)
    {
        if ($compileTranslationRecord->lectureFile) {
            $compileTranslationRecord->lectureFile()->delete();
        }
        $compileTranslationRecord->delete();
        return response(status: 204); 
    }

}