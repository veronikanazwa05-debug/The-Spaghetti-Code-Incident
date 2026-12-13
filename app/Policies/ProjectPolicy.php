<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /** Hanya klien yang boleh memasang proyek. */
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /** Hanya klien pemilik proyek yang boleh mengubahnya. */
    public function update(User $user, Project $project): bool
    {
        return $user->isClient() && $user->id === $project->client_id;
    }

    /** Pemilik atau admin boleh menghapus proyek. */
    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin() || $this->update($user, $project);
    }

    /** Hanya developer yang boleh mengajukan penawaran. */
    public function bid(User $user, Project $project): bool
    {
        return $user->isDeveloper();
    }

    /** Hanya pemilik proyek yang boleh memilih pemenang. */
    public function pick(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }
}
