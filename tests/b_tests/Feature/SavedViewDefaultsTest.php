<?php

namespace Tests\Feature;

use App\Models\SavedView;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class SavedViewDefaultsTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\CreateSavedViewOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_non_admin_can_set_shared_view_as_defaultOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_user_default_does_not_affect_other_usersOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_setting_default_replaces_previous_default_for_same_entityOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_cannot_set_default_on_inaccessible_viewOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_cross_tenant_view_default_is_forbiddenOperation;
    use \Tests\Feature\Concerns\SavedViewDefaultsTest\Test_index_returns_is_user_default_flagOperation;
}
