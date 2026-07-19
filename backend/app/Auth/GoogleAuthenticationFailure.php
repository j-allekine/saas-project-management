<?php

namespace App\Auth;

use Illuminate\Contracts\Debug\ShouldntReport;
use RuntimeException;

final class GoogleAuthenticationFailure extends RuntimeException implements ShouldntReport {}
