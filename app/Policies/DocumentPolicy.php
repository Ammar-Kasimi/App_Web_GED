<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Only the document's author or an admin can edit/delete it.
     * Anyone logged in can view/download (no method needed for that).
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