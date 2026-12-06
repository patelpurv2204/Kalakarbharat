<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Milestone;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    /**
     * Deliveries live on the private disk; the policy decides who may read
     * them, and the file is streamed without ever being publicly served.
     */
    public function delivery(Delivery $delivery)
    {
        $this->authorize('download', $delivery);

        abort_unless($delivery->file_path && Storage::disk('local')->exists($delivery->file_path), 404);

        return Storage::disk('local')->download($delivery->file_path, $delivery->file_name);
    }

    public function milestone(Milestone $milestone)
    {
        $this->authorize('download', $milestone);

        abort_unless($milestone->delivery_file && Storage::disk('local')->exists($milestone->delivery_file), 404);

        return Storage::disk('local')->download(
            $milestone->delivery_file,
            $milestone->delivery_file_name ?: basename($milestone->delivery_file)
        );
    }
}
