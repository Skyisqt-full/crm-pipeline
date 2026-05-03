<?php

namespace App\Http\Controllers;

use App\Enums\DealStage;
use App\Models\Deal;
use App\Services\PipelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PipelineController extends Controller
{
    public function index(Request $request, PipelineService $pipelineService): View
    {
        $this->authorize('viewAny', Deal::class);

        return view('pipeline.index', [
            'board' => $pipelineService->boardFor($request->user()),
            'stages' => DealStage::cases(),
        ]);
    }

    public function update(Request $request, Deal $deal, PipelineService $pipelineService): RedirectResponse
    {
        $this->authorize('moveStage', $deal);

        $validated = $request->validate([
            'stage' => ['required', Rule::in(DealStage::values())],
        ]);

        $pipelineService->moveStage($deal, DealStage::from($validated['stage']), $request->user());

        return back()->with('toast', 'Стадия сделки обновлена.');
    }
}
