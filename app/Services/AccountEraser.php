<?php

namespace App\Services;

use App\Models\Biolink;
use App\Models\BiolinkItem;
use App\Models\Click;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AccountEraser
{
    /**
     * Erase an account and every trace it left behind: biolink and its items,
     * shortlinks, custom domains, click analytics for both link types, and the
     * uploaded profile images on disk.
     *
     * Foreign keys already cascade, but `clicks` is a denormalized table with no
     * FK (it stores a polymorphic link_id), so it must be cleaned explicitly.
     * Files on disk are removed before the rows disappear.
     */
    public function erase(User $user): void
    {
        $biolink = $user->biolink()->first();
        $shortlinkIds = $user->shortlinks()->pluck('id');
        $itemIds = $biolink
            ? BiolinkItem::where('biolink_id', $biolink->id)->pluck('id')
            : collect();

        $this->deleteFiles($user, $biolink);

        DB::transaction(function () use ($user, $shortlinkIds, $itemIds) {
            if ($shortlinkIds->isNotEmpty()) {
                Click::where('link_type', 'shortlink')
                    ->whereIn('link_id', $shortlinkIds)
                    ->delete();
            }

            if ($itemIds->isNotEmpty()) {
                Click::where('link_type', 'biolink')
                    ->whereIn('link_id', $itemIds)
                    ->delete();
            }

            // Reports are moderation records that may concern other accounts, so
            // they survive — but the reporter's PII is scrubbed. `user_id` is
            // cleared by the FK's nullOnDelete.
            $user->reports()->update(['reporter_email' => null]);

            $user->biolink()->delete();
            $user->shortlinks()->delete();
            $user->domains()->delete();

            $user->delete();
        });
    }

    /**
     * Remove uploaded avatars for both the account and its biolink.
     */
    private function deleteFiles(User $user, ?Biolink $biolink): void
    {
        foreach ([$user->profile_image, $biolink?->profile_image] as $relative) {
            if (! $relative) {
                continue;
            }

            $path = storage_path('app/public/'.ltrim($relative, '/'));

            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
