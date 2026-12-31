<?php

namespace Tests\Feature;

use App\Core\BaseController;
use App\Core\BaseModel;
use App\Core\BaseRepository;
use App\Core\BaseService;
use App\Models\Deal;
use App\Models\User;
use App\Support\Constants;
use Illuminate\Contracts\Auth\Authenticatable;
use Tests\TestCase;

class ModularArchitectureTest extends TestCase
{
    public function test_framework_paths_resolve_to_the_repository_modules(): void
    {
        $root = dirname(base_path());
        $this->assertSame($root, app()->environmentPath());
        $this->assertSame($root.'/database', database_path());
        $this->assertSame($root.'/client/resources', resource_path());
        $this->assertSame($root.'/server/public', public_path());
    }

    public function test_core_inheritance_keeps_user_authentication_contracts(): void
    {
        foreach ([BaseController::class, BaseModel::class, BaseRepository::class, BaseService::class] as $base) {
            $this->assertTrue((new \ReflectionClass($base))->isAbstract());
        }
        $this->assertInstanceOf(BaseModel::class, new User);
        $this->assertInstanceOf(Authenticatable::class, new User);
    }

    public function test_public_model_constants_are_backed_by_shared_domain_data(): void
    {
        $json = json_decode(file_get_contents(dirname(base_path()).'/shared-constants/constants.json'), true);
        $this->assertSame($json['DEAL_STAGES'], Deal::STAGES);
        $this->assertSame('admin', Constants::get('ENUM_ADMIN'));
        $this->expectException(\InvalidArgumentException::class);
        Constants::get('INVALID_DOMAIN_KEY');
    }
}
