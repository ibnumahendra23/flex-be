<?php

namespace App\Repositories\Dashboard\Staff;

use App\Enums\FeatureStatusEnum;
use App\Models\Calculator;
use App\Models\RequestFeature;
use App\Models\RequestFeatureComment;
use App\Models\RequestFeatureReaction;
use Auth;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class StaffRepository implements StaffRepositoryInterface
{
    public function listRequestFeatures(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = RequestFeature::query()
            ->filter($filters)
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeRequestFeature($input): RequestFeature
    {
        $user = Auth::user();
        $input['status'] = FeatureStatusEnum::IDEA->value;
        $input['created_by'] = $user->id;
        $requestFeature = RequestFeature::create($input);

        return $requestFeature->refresh();
    }

    public function reactionRequestFeature($requestFeature, $input): RequestFeature
    {
        $reaction = $input['reaction'] ?? null;

        if (!in_array($reaction, ['like', 'dislike'])) {
            return $requestFeature->refresh();
        }

        $userId = Auth::id();

        DB::transaction(function () use ($requestFeature, $userId, $reaction) {
            // refresh model di dalam transaction supaya count yang dibaca up-to-date
            $requestFeature->refresh();

            $userReaction = $requestFeature->reactions()->where('user_id', $userId)->first();

            // 1) belum ada reaction -> buat dan increment
            if (!$userReaction) {
                $requestFeature->reactions()->create([
                    'user_id'  => $userId,
                    'reaction' => $reaction,
                ]);

                if ($reaction === 'like') {
                    $requestFeature->increment('likes');
                } else {
                    $requestFeature->increment('dislikes');
                }

                return;
            }

            // 2) reaction sama dengan yang dikirim -> toggle off (hapus) dan decrement
            if ($userReaction->reaction === $reaction) {
                $userReaction->delete();

                if ($reaction === 'like') {
                    if ($requestFeature->likes > 0) {
                        $requestFeature->decrement('likes');
                    }
                } else {
                    if ($requestFeature->dislikes > 0) {
                        $requestFeature->decrement('dislikes');
                    }
                }

                return;
            }

            // 3) reaction berbeda -> ubah reaction, decrement counter lama, increment counter baru
            $old = $userReaction->reaction;
            $userReaction->update(['reaction' => $reaction]);

            if ($old === 'like') {
                if ($requestFeature->likes > 0) {
                    $requestFeature->decrement('likes');
                }
                $requestFeature->increment('dislikes');
            } else { // old === 'dislike'
                if ($requestFeature->dislikes > 0) {
                    $requestFeature->decrement('dislikes');
                }
                $requestFeature->increment('likes');
            }
        });

        return $requestFeature->refresh();
    }

    public function updateRequestFeature(RequestFeature $requestFeature, $input): RequestFeature
    {
        $requestFeature->title = $input['title'] ?? $requestFeature->title;
        $requestFeature->description = $input['description'] ?? $requestFeature->description;
        $requestFeature->status = $input['status'] ?? $requestFeature->status;
        $requestFeature->save();
        return $requestFeature->refresh();
    }

    public function getRequestFeatureByIds(array $ids): Collection
    {
        return RequestFeature::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyRequestFeature(RequestFeature $requestFeature, bool $force = false): RequestFeature
    {
        if ($force && $requestFeature->trashed()) {
            $requestFeature->forceDelete();
        } else {
            $requestFeature->delete();
        }

        return $requestFeature;
    }

    public function listRequestFeatureComments($requestFeature, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $query = RequestFeatureComment::query()
            ->with('user')
            ->where('request_feature_id', $requestFeature->id);

        $query->orderBy('created_at', 'desc');
        return $query->paginate($perPage);
    }

    public function storeRequestFeatureComments($requestFeature, $input): RequestFeatureComment
    {
        $requestFeature->comments = $requestFeature->comments + 1;
        $requestFeature->save();

        $comment = new RequestFeatureComment;
        $comment->request_feature_id = $requestFeature->id;
        $comment->user_id = Auth::id();
        $comment->comment = $input['comment'] ?? '';
        $comment->save();

        return $comment->refresh()->load('user');
    }
}
