<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadFileController extends Controller
{
    public function __invoke(Download $download): StreamedResponse
    {
        abort_unless($download->is_active, 404);
        abort_unless(filled($download->file_path) && Storage::disk('public')->exists($download->file_path), 404);

        $download->increment('download_count');

        $extension = pathinfo($download->file_path, PATHINFO_EXTENSION);
        $filename = Str::slug($download->title ?: 'dokumen-man2').($extension !== '' ? ".{$extension}" : '');

        return Storage::disk('public')->download($download->file_path, $filename);
    }
}
