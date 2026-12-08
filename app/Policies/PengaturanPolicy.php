<?php

namespace App\Policies;

class PengaturanPolicy extends AdminPanelPolicy
{
    protected bool $superadminOnly = true;
}
