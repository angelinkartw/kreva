<?php

namespace App\View\Components\Admin;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserAvatar extends Component
{
    public function __construct(
        public User $user,
        public ?string $fallbackPath = null,
        public string $size = 'h-12 w-12',
    ) {}

    public function render(): View
    {
        return view('components.admin.user-avatar');
    }
}
