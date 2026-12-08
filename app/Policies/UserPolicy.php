<?php

namespace App\Policies;

class UserPolicy extends AdminPanelPolicy
{
    protected bool $superadminOnly = true;
}
