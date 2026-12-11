<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case UPLOADED = 'uploaded';

    case PROCESSING = 'processing';

    case INDEXED = 'indexed';

    case FAILED = 'failed';
}
