<?php

namespace App\Repositories\Dashboard\Cost;

use App\Enums\CostStatusEnum;
use App\Helpers\FileHelper;
use App\Models\Cost;
use App\Models\CostAttachment;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class CostRepository implements CostRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Cost::where('company_id', $mainCompany->id)->with('project')
            ->filter($filters)
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeCostByAi($responseByAi, $request): Cost
    {
        return DB::transaction(function () use ($responseByAi, $request) {
            $user = Auth::user();
            $mainCompany = $user->mainCompany();

            $payload = json_decode($responseByAi, true);

            $costPayload = [
                'company_id' => $mainCompany->id,
                'project_id' => $request['project_id'] ?? null,
                'company' => $payload['company'] ?? null,
                'due_date' => $payload['due_date'] ?? null,
                'description' => $payload['description'] ?? null,
                'amount' => $payload['amount'] ?? null,
                'percentage' => $payload['percentage'] ?? 0,
                'vat_amount' => $payload['vat_amount'] ?? 0,
                'total_amount' => $payload['total_amount'] ?? 0,
                'notes' => $payload['notes'] ?? null,
                'status' => CostStatusEnum::CONCEPT->value,
                'tags' => $payload['tags'] ?? null,
            ];
            $cost = Cost::create($costPayload);
            $cost->save();

            $file = request()->file('attachments');
            if ($file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'attachments',
                    'costs',
                    null
                );
                $request['url'] = $attachmentData['url'];
                $request['path'] = $attachmentData['path'];

                $cost->costAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
            }

            return $cost;
        });
    }

    public function store(array $data): Cost
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            throw new \Exception('User does not have a main company.');
        }

        $data['company_id'] = $mainCompany->id;

        $cost = Cost::create($data);

        return $cost;
    }

    public function show(Cost $data): Cost
    {
        return $data->load('project');
    }

    public function getByIds(array $ids): Collection
    {
        return Cost::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroy(Cost $cost, bool $force = false): Cost
    {

        if ($force && $cost->trashed()) {
            $cost->forceDelete();
        } else {
            $cost->delete();
        }

        return $cost;
    }

    public function update(Cost $cost, array $input): Cost
    {
        $input['tags'] = $input['tags'] ?? [];
        $cost->update($input);
        return $cost->refresh();
    }

    public function attachments(Cost $cost, array $input): Cost
    {
        $existingAttachmentMap = $cost->costAttachments->pluck('url', 'path')->toArray();
        $allAttachments = $input['urls'] ?? null;

        if (request()->hasFile('attachments')) {
            $user = auth()->user();
            $mainCompany = $user->mainCompany();
            $files = Arr::wrap(request()->file('attachments'));
            foreach ($files as $file) {
                if (!$file) {
                    continue;
                }
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'attachments',
                    'costs',
                    null
                );

                $cost->costAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
                $allAttachments = ($allAttachments ?? array_values($existingAttachmentMap));
                $allAttachments[] = $attachmentData['url'];
            }
        }

        if (is_array($allAttachments)) {
            $urlsToKeep = array_filter($allAttachments);
            $attachmentToDelete = array_filter($existingAttachmentMap, function ($url) use ($urlsToKeep) {
                return !in_array($url, $urlsToKeep);
            });
            if (!empty($attachmentToDelete)) {
                FileHelper::deleteMultipleFiles(array_keys($attachmentToDelete));
                $cost->costAttachments()->whereIn('url', array_values($attachmentToDelete))->delete();
            }
        }

        return $cost;
    }

    public function listAttachments(Cost $data, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $query = CostAttachment::where('cost_id', $data->id);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }
}
