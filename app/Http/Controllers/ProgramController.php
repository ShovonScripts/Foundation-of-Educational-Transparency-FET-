<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::published()->latestPublished()
            ->select('id', 'title', 'slug', 'short_description', 'description', 'thumbnail', 'banner_image', 'icon', 'published_at')
            ->with('author:id,name')
            ->paginate(12);

        return view('pages.programs', compact('programs'));
    }

    public function show(Program $program)
    {
        if ($program->status !== ContentStatus::Published) {
            abort(404);
        }

        return view('pages.program-detail', compact('program'));
    }
}
