<?php

namespace App\Services;

use App\Models\Deal;
use App\Services\BusinessModeService;
use Carbon\Carbon;
use Fmt;
class DocumentMergeService extends \App\Core\BaseService
{
    use \App\Services\Concerns\DocumentMergeService\Merge;
    use \App\Services\Concerns\DocumentMergeService\BuildMergeData;
    use \App\Services\Concerns\DocumentMergeService\FormatCurrency;
    use \App\Services\Concerns\DocumentMergeService\FormatDate;
    use \App\Services\Concerns\DocumentMergeService\GeneratePrintHtml;
    use \App\Services\Concerns\DocumentMergeService\PreviewWithSampleData;
    /**
     * Currency fields that should be formatted with Fmt::currency().
     */
    protected array $currencyFields = \App\Support\Constants::DATA_MAPS['APP_SERVICES_DOCUMENTMERGESERVICE_CURRENCYFIELDS'];
    /**
     * Date fields that should be formatted for human readability.
     */
    protected array $dateFields = \App\Support\Constants::DATA_MAPS['APP_SERVICES_DOCUMENTMERGESERVICE_DATEFIELDS'];
}
