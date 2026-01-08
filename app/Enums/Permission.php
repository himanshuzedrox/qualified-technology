<?php

namespace App\Enums;

use App\Enums\Concerns\Enum;

enum Permission: string
{
    use Enum;

    case ACCESS_ADMIN = 'access-filament';

    case CREATE_ITEMS = 'create-items';
    case VIEW_ITEMS = 'view-items';
    case EDIT_ITEMS = 'edit-items';
    case UPDATE_ITEMS = 'update-items';
    case DELETE_ITEMS = 'delete-items';
}
