<?php

use App\Http\Controllers\AiSettingController;
use App\Http\Controllers\ChannelIdentityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MetadataGenerationController;
use App\Http\Controllers\MusicGenerationController;
use App\Http\Controllers\ProjectBriefController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QualityCheckController;
use App\Http\Controllers\ThumbnailGenerationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // AI Settings
    Route::get('/ai-settings', [AiSettingController::class, 'index'])->name('ai-settings.index');
    Route::put('/ai-settings', [AiSettingController::class, 'update'])->name('ai-settings.update');
    Route::post('/ai-settings/test', [AiSettingController::class, 'testConnection'])->name('ai-settings.test');

    Route::resource('projects', ProjectController::class);

    Route::post('/projects/{project}/generate-brief', [ProjectBriefController::class, 'store'])
        ->name('projects.generate-brief');
    Route::put('/projects/{project}/save-brief', [ProjectBriefController::class, 'update'])
        ->name('projects.save-brief');

    Route::post('/projects/{project}/generate-music-prompt', [MusicGenerationController::class, 'generatePrompt'])
        ->name('projects.generate-music-prompt');
    Route::post('/projects/{project}/generate-music-audio', [MusicGenerationController::class, 'generateAudio'])
        ->name('projects.generate-music-audio');
    Route::post('/projects/{project}/upload-music', [MusicGenerationController::class, 'upload'])
        ->name('projects.upload-music');
    Route::post('/projects/{project}/music/{musicGeneration}/select', [MusicGenerationController::class, 'select'])
        ->name('projects.music.select');

    // Thumbnail Routes
    Route::post('/projects/{project}/generate-thumbnail-prompt', [ThumbnailGenerationController::class, 'generatePrompt'])->name('projects.generate-thumbnail-prompt');
    Route::post('/projects/{project}/thumbnails', [ThumbnailGenerationController::class, 'store'])->name('projects.thumbnail.store');
    Route::post('/projects/{project}/thumbnails/{thumbnailGeneration}/select', [ThumbnailGenerationController::class, 'select'])->name('projects.thumbnail.select');
    Route::delete('/projects/{project}/thumbnails/{thumbnailGeneration}', [ThumbnailGenerationController::class, 'destroy'])->name('projects.thumbnail.destroy');

    Route::post('/projects/{project}/generate-metadata', [MetadataGenerationController::class, 'store'])
        ->name('projects.generate-metadata');
    Route::post('/projects/{project}/metadata/{metadataGeneration}/select', [MetadataGenerationController::class, 'select'])
        ->name('projects.metadata.select');
    Route::put('/projects/{project}/metadata/{metadataGeneration}', [MetadataGenerationController::class, 'update'])
        ->name('projects.metadata.update');

    Route::post('/projects/{project}/quality-check', [QualityCheckController::class, 'store'])
        ->name('projects.quality-check');

    Route::post('/projects/{project}/exports', [ExportController::class, 'store'])
        ->name('projects.exports.store');
    Route::get('/projects/{project}/exports/{export}/download', [ExportController::class, 'download'])
        ->name('projects.exports.download');

    Route::resource('channel-identities', ChannelIdentityController::class);
});
