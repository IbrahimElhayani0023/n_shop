<?php

namespace App\Policies;

use App\Models\Cart;
use App\Models\User;

class CartPolicy
{
    public function manage(User $user, Cart $cart): bool
    {
        return $user->isClient() && $cart->user_id === $user->id;
    }
}
