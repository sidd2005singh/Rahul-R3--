<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('download/{image}', [ImageController::class, 'download'])->name('image.download');

Route::post('delete/{image}', [ImageController::class, 'delete'])->name('image.delete');

Route::post('upload', [ImageController::class, 'upload'])->name('image.upload');

Route::post('image/sort', [ImageController::class, 'sort'])->name('image.sort');

// Route::get('storage/{filename}', function ($filename)
// {
//     return Image::make(storage_path('public/' . $filename))->response();
// });

// Route::get('download/{filename}', function($filename)
// {
//     // Check if file exists in app/storage/file folder
//     // $file_path = storage_path($filename);
//     $file_path = storage_path($filename);
// 	echo "<pre>"; print_r($file_path); echo "</pre>"; exit();
//     if (file_exists($file_path)){
//         // Send Download
//         return Response::download($file_path, $filename, [
//             'Content-Length: '. filesize($file_path)
//         ]);
//     }

// 	return back()->with('error', trans('messages.file_not_exist'));
// })
// ->where('filename', '[A-Za-z0-9\-\_\.]+')->name('image.download');
