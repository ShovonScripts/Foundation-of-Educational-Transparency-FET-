<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageFields;
use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    use HandlesImageFields;
    // Middleware is applied via route groups in admin.php
}
