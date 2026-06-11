<?php

declare(strict_types=1);

namespace App\Types;

/**
 * @template T of BaseModel
 * @phpstan-type UserShape array{id:int,name:string,email?:string}
 */
interface Renderable extends \JsonSerializable
{
    public function render(): string;
}

interface Auditable
{
    public function audit(string $event): void;
}

trait Loggable
{
    public function log(string $message): void
    {
        error_log('[fixture] ' . $message);
    }
}

trait ShadowLogger
{
    public function log(string $message): void
    {
        error_log('[shadow] ' . $message);
    }
}

enum Status: string
{
    case ACTIVE = 'active';
    case DISABLED = 'disabled';
    case PENDING = 'pending';
}

abstract class BaseModel implements Renderable
{
    /** @var array<string,mixed> */
    protected array $attributes = [];

    public const KIND = 'base-model';

    public function __construct(
        public string $name = 'guest',
        protected ?int $id = null,
        private readonly string|int|null $externalId = null
    ) {
        $this->attributes['created_at'] = __FILE__ . ':' . __LINE__;
    }

    abstract public function render(): string;

    public function jsonSerialize(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'kind' => static::KIND];
    }

    public function setAttribute(string $key, mixed $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function getAttribute(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }
}

final class UserRecord extends BaseModel implements Auditable, \Countable
{
    use Loggable, ShadowLogger {
        Loggable::log insteadof ShadowLogger;
        ShadowLogger::log as public shadowLog;
    }

    public const KIND = 'user-record';
    public static int $instances = 0;

    /** @var array<int,string>|null */
    private array|null $roles = null;

    public function __construct(string $name = 'anon', ?int $id = null, string|int|null $externalId = null)
    {
        parent::__construct($name, $id, $externalId);
        self::$instances++;
    }

    /** @param array<string,mixed> $data */
    public static function factory(array $data): static
    {
        return new static((string)($data['name'] ?? 'anon'), (int)($data['id'] ?? 0));
    }

    public function render(): string
    {
        return '<span>' . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . '</span>';
    }

    public function audit(string $event): void
    {
        $this->log($event);
    }

    public function count(): int
    {
        return count($this->roles ?? []);
    }

    public function withRoles(array|string|null $roles = null): self
    {
        $this->roles = is_array($roles) ? $roles : [$roles ?? 'guest'];
        return $this;
    }
}
