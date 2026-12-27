<?php

namespace App\Policies;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;

/**
 * Server-side authorization for all editorial content (PRD §4.3, §12.3).
 * Registered for Activity, Post, Announcement, Achievement, Program,
 * Page, and Gallery in AppServiceProvider.
 *
 * Front-end visibility is never a security boundary: every action is
 * checked here, not just in the interface.
 */
class ContentPolicy
{
    /** All authenticated admin users may browse content lists. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('dashboard.view');
    }

    public function view(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Contributors create within their own scope; editors, admins, and
     * super admins create freely (PRD §4.3 permission matrix).
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('content.create');
    }

    /**
     * Editors may edit any content in their assigned scope; contributors
     * may only edit their own drafts (PRD §4.3).
     */
    public function update(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        if ($user->hasPermission('content.edit.any')) {
            return true;
        }

        return $user->hasPermission('content.edit.own')
            && $content->author_id === $user->getKey();
    }

    /**
     * Archive/unpublish is the default destructive action; permanent
     * deletion is restricted (PRD §9.2).
     */
    public function delete(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        return $this->update($user, $content);
    }

    public function restore(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        return $this->update($user, $content);
    }

    /**
     * Permanent deletion (PRD §4.3): Super Administrators may delete any
     * content; other roles with the permission may only delete content
     * that is not published yet ("Restricted").
     */
    public function forceDelete(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        if (! $user->hasPermission('content.delete.permanent')) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $content->status->value !== 'published';
    }

    /**
     * Approve / publish rights (PRD §4.3). Default policy for Admissions
     * Managers: they prepare and submit SPMB content; publication of
     * other content requires an Editor or Administrator approval.
     */
    public function publish(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        if ($user->hasPermission('content.approve')) {
            return true;
        }

        return $user->hasPermission('content.approve.spmb')
            && $content instanceof Page
            && $content->page_type?->value === 'spmb';
    }

    public function approve(User $user, Activity|Achievement|Announcement|Gallery|Page|Post|Program $content): bool
    {
        return $this->publish($user, $content);
    }
}
