<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;

/**
 * Media library authorization (PRD §4.3, §8.6). Contributors may upload
 * and manage their own media; administrators manage the whole library.
 */
class MediaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('media.view');
    }

    public function view(User $user, Media $media): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('media.upload');
    }

    public function update(User $user, Media $media): bool
    {
        return $user->hasPermission('media.manage')
            || ($user->hasPermission('media.upload') && $media->uploader_id === $user->getKey());
    }

    public function delete(User $user, Media $media): bool
    {
        return $this->update($user, $media);
    }
}
