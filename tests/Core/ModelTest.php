<?php

namespace Tests\Core;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Core\Conversion;
use ContextDev\Core\Conversion\CoerceState;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\DumpState;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PrefixConverter implements Converter
{
    public function coerce(mixed $value, CoerceState $state): mixed
    {
        return is_string($value) ? 'prefix-'.$value : $value;
    }

    public function dump(mixed $value, DumpState $state): mixed
    {
        return $value;
    }
}

class Dog implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Optional(type: new PrefixConverter)]
    public ?string $tag;

    #[Required]
    public string $name;

    #[Required('age_years')]
    public int $ageYears;

    /** @var list<string>|null */
    #[Optional]
    public ?array $friends;

    #[Required]
    public ?string $owner;

    /**
     * @param list<string>|null $friends
     */
    public function __construct(
        string $name,
        int $ageYears,
        ?string $owner,
        ?array $friends = null,
    ) {
        $this->initialize();

        $this->name = $name;
        $this->ageYears = $ageYears;
        $this->owner = $owner;

        null !== $friends && $this['friends'] = $friends;
    }
}

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class ModelTest extends TestCase
{
    #[Test]
    public function testCoercesEachFieldOnce(): void
    {
        $dog = Conversion::coerce(Dog::class, ['tag' => 'one', 'age_years' => '12']);
        $this->assertInstanceOf(Dog::class, $dog);
        $this->assertSame('prefix-one', $dog->tag);
        $this->assertSame(12, $dog->ageYears);

        $dog['tag'] = 'two';
        $this->assertSame('prefix-two', $dog->tag);
        $this->assertSame('prefix-three', Dog::fromArray(['tag' => 'three'])->tag);
    }

    #[Test]
    public function testPreservesUnknownAndIncompatibleFields(): void
    {
        $dog = Conversion::coerce(Dog::class, ['age_years' => 'unknown', 'owner' => null, 'extra' => true]);
        $this->assertInstanceOf(Dog::class, $dog);
        $this->assertSame('unknown', $dog['ageYears']);
        $this->assertTrue($dog['extra']);
        $this->assertTrue($dog->offsetExists('owner'));
        $this->assertFalse($dog->offsetExists('friends'));
    }

    #[Test]
    public function testBasicGetAndSet(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertEquals(12, $model->ageYears);

        ++$model->ageYears;
        $this->assertEquals(13, $model->ageYears);
    }

    #[Test]
    public function testNullAccess(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertNull($model->owner);
        $this->assertNull($model->friends);
    }

    #[Test]
    public function testArrayGetAndSet(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $model->friends ??= [];
        $this->assertEquals([], $model->friends);
        $model->friends[] = 'Alice';
        $this->assertEquals(['Alice'], $model->friends);
    }

    #[Test]
    public function testDiscernsBetweenNullAndUnset(): void
    {
        $modelUnsetFriends = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $modelNullFriends = new Dog(name: 'bob', ageYears: 12, owner: null);
        $modelNullFriends->friends = null;

        $this->assertEquals(12, $modelUnsetFriends->ageYears);
        $this->assertEquals(12, $modelNullFriends->ageYears);

        $this->assertTrue($modelUnsetFriends->offsetExists('ageYears'));
        $this->assertTrue($modelNullFriends->offsetExists('ageYears'));

        $this->assertNull($modelUnsetFriends->friends);
        $this->assertNull($modelNullFriends->friends);

        $this->assertFalse($modelUnsetFriends->offsetExists('friends'));
        $this->assertTrue($modelNullFriends->offsetExists('friends'));
    }

    #[Test]
    public function testIssetOnOmittedProperties(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertFalse(isset($model->owner));
        $this->assertFalse(isset($model->friends));
    }

    #[Test]
    public function testSerializeBasicModel(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: 'Eve', friends: ['Alice', 'Charlie']);
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"friends":["Alice","Charlie"],"owner":"Eve"}',
            json_encode($model)
        );
    }

    #[Test]
    public function testSerializeModelWithOmittedProperties(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"owner":null}',
            json_encode($model)
        );
    }

    #[Test]
    public function testSerializeModelWithExplicitNull(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $model->friends = null;
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"friends":null,"owner":null}',
            json_encode($model)
        );
    }
}
