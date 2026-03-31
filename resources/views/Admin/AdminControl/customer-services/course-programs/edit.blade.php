@extends('admin.program-stages.form', [
    'stage' => $programStage,
    'courses' => \App\Models\Course::select('id', 'title_ar', 'title_en')->where('is_active', true)->orderBy('title_ar')->get(),
    'pageTitle' => __('Edit Stage')
])