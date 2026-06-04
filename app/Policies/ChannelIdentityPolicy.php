<?php

namespace App\Policies;

use App\Models\ChannelIdentity;
use App\Models\User;

class ChannelIdentityPolicy
{
    public function view(User $user, ChannelIdentity $channelIdentity): bool
    {
        return $user->id === $channelIdentity->user_id;
    }

    public function update(User $user, ChannelIdentity $channelIdentity): bool
    {
        return $user->id === $channelIdentity->user_id;
    }

    public function delete(User $user, ChannelIdentity $channelIdentity): bool
    {
        return $user->id === $channelIdentity->user_id;
    }
}
