<?php

namespace App\Repositories\Dashboard\Pipeline;

use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Models\PipelineDocument;
use App\Models\PipelineNote;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface PipelineRepositoryInterface
{
    public function listPipelineCard(Request $request): LengthAwarePaginator;
    public function storePipelineCard(array $data): PipelineCard;
    public function getPipelineCardByIds(array $ids): Collection;
    public function destroyPipelineCard(PipelineCard $pipelineCard, bool $force = false): PipelineCard;
    public function updatePipelineCard(PipelineCard $pipelineCard, array $input): PipelineCard;

    public function listPipelines(PipelineCard $data, Request $request): LengthAwarePaginator;
    public function storePipelines(array $data): Pipeline;
    public function getPipelineByIds(array $ids): Collection;
    public function destroyPipelines(Pipeline $pipeline, bool $force = false): Pipeline;
    public function updatePipelines(Pipeline $pipeline, array $input): Pipeline;
    public function showPipelines(Pipeline $data): Pipeline;

    public function listNotesPipelines(Pipeline $data, Request $request): LengthAwarePaginator;
    public function storeNotesPipelines(Pipeline $data, array $input): PipelineNote;
    public function getPipelineNoteByIds(array $ids): Collection;
    public function destroyNotesPipelines(PipelineNote $pipelineNote, bool $force = false): PipelineNote;

    public function listDocumentsPipelines(Pipeline $data, Request $request): LengthAwarePaginator;
    public function storeDocumentsPipelines(Pipeline $pipeline, array $input): Collection;
    public function getPipelineDocumentByIds(array $ids): Collection;
    public function destroyDocumentsPipelines(PipelineDocument $pipelineDocument, bool $force = false): PipelineDocument;
}
