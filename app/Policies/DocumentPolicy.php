<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Anyone can view a public document. A private document is only
     * visible to its owner or an admin.
     */
    public function view(User $user, Document $document): bool
    {
        return $document->is_public || $user->id === $document->user_id || $user->isAdmin();
    }

    /**
     * Only the document's author or an admin can edit/delete it.
     */
    public function update(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }
}
