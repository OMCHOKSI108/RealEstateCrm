<?php

namespace App\Http\Controllers;

use App\Services\BusinessModeService;
use Illuminate\Http\Request;
class KnowledgeBaseController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\KnowledgeBaseController\Index;
    use \App\Http\Controllers\Concerns\KnowledgeBaseController\Show;
    use \App\Http\Controllers\Concerns\KnowledgeBaseController\GetArticles;
}
