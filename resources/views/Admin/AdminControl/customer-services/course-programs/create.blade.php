@extends('program-stages.form', [
    'stage' => new \App\Models\ProgramStage,
    'courses' => \App\Models\Course::select('id', 'title_ar', 'title_en')->where('is_active', true)->orderBy('title_ar')->get(),
    'pageTitle' => __('Add New Stage')
])