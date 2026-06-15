<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\BelongsToUser;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

/**
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property CarbonInterface|null $deleted_at
 */
abstract class BaseModel extends Model implements AuditableContract
{
    use Auditable;
    use BelongsToUser;
    use HasUlids;
    use SoftDeletes;

    protected bool $isUserOwned = false;

    /**
     * Human-readable descriptions per field (docs/agents).
     *
     * @var array<string, string>
     */
    protected array $fieldDescriptions = [];

    /**
     * Relations that block deletion when they still have records.
     *
     * @var list<string>
     */
    protected array $preventDeleteWhenHas = [];

    public function isUserOwned(): bool
    {
        return $this->isUserOwned;
    }

    /**
     * @return list<string>
     */
    public function preventDeleteWhenHas(): array
    {
        return $this->preventDeleteWhenHas;
    }

    public function permissionResource(): string
    {
        return (string) Str::of(class_basename($this))->kebab()->plural();
    }

    /**
     * Sibling group for ordering (used by the Sortable trait).
     *
     * @return list<string>
     */
    public function orderScopeFields(): array
    {
        return ['owner_id'];
    }
}
