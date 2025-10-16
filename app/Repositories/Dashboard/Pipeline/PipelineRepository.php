<?php

namespace App\Repositories\Dashboard\Pipeline;

use App\Helpers\FileHelper;
use App\Mail\Pipeline\PipelineSend;
use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Models\PipelineDocument;
use App\Models\PipelineNote;
use DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class PipelineRepository implements PipelineRepositoryInterface
{
    public function listPipelineCard(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $filters = $request->input('filters', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = PipelineCard::where('company_id', $mainCompany->id)->filter($filters);

        return $query->paginate($perPage);
    }

    public function storePipelineCard(array $data): PipelineCard
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        return DB::transaction(function () use ($data) {
            return PipelineCard::create($data);
        });
    }

    public function getPipelineCardByIds(array $ids): Collection
    {
        return PipelineCard::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyPipelineCard(PipelineCard $pipelineCard, bool $force = false): PipelineCard
    {
        if ($force && $pipelineCard->trashed()) {
            $pipelineCard->forceDelete();
        } else {
            $pipelineCard->delete();
        }

        return $pipelineCard;
    }

    public function updatePipelineCard(PipelineCard $pipelineCard, array $input): PipelineCard
    {
        return DB::transaction(function () use ($pipelineCard, $input) {
            $pipelineCard->update($input);

            return $pipelineCard;
        });
    }

    //=================================== Pipeline ================================\\
    public function listPipelines(PipelineCard $data, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Pipeline::where('company_id', $mainCompany->id)
            ->where('pipeline_card_id', $data->id)->with('moduleable');

        return $query->paginate($perPage);
    }

    public function showPipelines(Pipeline $data): Pipeline
    {
        return Pipeline::with('moduleable')->findOrFail($data->id);
    }

    public function storePipelines(array $data): Pipeline
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        return DB::transaction(function () use ($data) {
            return Pipeline::create($data);
        });
    }
    public function getPipelineByIds(array $ids): Collection
    {
        return Pipeline::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyPipelines(Pipeline $pipeline, bool $force = false): Pipeline
    {
        if ($force && $pipeline->trashed()) {
            $pipeline->forceDelete();
        } else {
            $pipeline->delete();
        }

        return $pipeline;
    }

    public function updatePipelines(Pipeline $pipeline, array $input): Pipeline
    {
        return DB::transaction(function () use ($pipeline, $input) {
            $pipeline->update($input);

            $pipelineCard = PipelineCard::find($input['pipeline_card_id']);
            if ($pipelineCard->send_email_automatic) {
                $receiver = $pipeline->moduleable->lead[0]->email ?? $pipeline->moduleable->leads[0]->email;

                $name = $pipeline->moduleable->lead[0]->name ?? $pipeline->moduleable->leads[0]->name;

                Mail::to($receiver)->queue(new PipelineSend($name, $pipelineCard));
            }

            return $pipeline;
        });
    }

    //=================================== Pipeline Note ================================\\
    public function listNotesPipelines(Pipeline $data, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = PipelineNote::where('pipeline_id', $data->id);

        return $query->paginate($perPage);
    }

    public function storeNotesPipelines(Pipeline $data, array $input): PipelineNote
    {
        return DB::transaction(function () use ($data, $input) {
            return $data->notes()->create([
                'notes' => $input['notes'],
                'created_by' => auth()->id(),
            ]);
        });
    }
    public function getPipelineNoteByIds(array $ids): Collection
    {
        return PipelineNote::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyNotesPipelines(PipelineNote $pipelineNote, bool $force = false): PipelineNote
    {
        if ($force && $pipelineNote->trashed()) {
            $pipelineNote->forceDelete();
        } else {
            $pipelineNote->delete();
        }

        return $pipelineNote;
    }

    //=================================== Pipeline Document ================================\\
    public function listDocumentsPipelines(Pipeline $data, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = PipelineDocument::where('pipeline_id', $data->id)
            ->where('type', $request->input('type'));
        if ($request->type === 'quote') {
            $query->with('quoteAttachments');
        }

        if ($request->type === 'agreement') {
            $query->with('agreementAttachments');
        }

        if ($request->type === 'invoice') {
            $query->with('invoiceAttachments');
        }

        return $query->paginate($perPage);
    }

    public function storeDocumentsPipelines(Pipeline $pipeline, array $input): Collection
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $collection = collect();
        // create agreement documents
        if (request()->hasFile('documents')) {
            foreach (request()->file('documents') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'pipeline_documents',
                    'company',
                    null
                );

                $collection->add(
                    $pipeline->documents()->create([
                        'type' => $input['type'],
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ])
                );
            }
        } else {
            foreach ($input['type_id'] as $value) {
                $collection->add(
                    $pipeline->documents()->create([
                        'type' => $input['type'],
                        'type_id' => $value,
                    ])
                );
            }
        }
        return $collection;
    }
    public function getPipelineDocumentByIds(array $ids): Collection
    {
        return PipelineDocument::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyDocumentsPipelines(PipelineDocument $pipelineDocument, bool $force = false): PipelineDocument
    {
        if ($force && $pipelineDocument->trashed()) {
            $pipelineDocument->forceDelete();
        } else {
            $pipelineDocument->delete();
        }

        return $pipelineDocument;
    }
}
