<?php
declare(strict_types=1);

namespace Near\JsonRpc\Generated\Models;

/**
 * Chunk endorsements of one shard, summed over its chunk validators.
 */
final readonly class ShardChunkEndorsementsView implements \Near\JsonRpc\Models\ModelJsonSerializable
{
    /** @var array<string, mixed> */
    private array $extra;

    public function __construct(
        /**
         * Number of chunk endorsements expected for this shard: one per chunk validator per block,
         * including blocks that miss the shard's chunk.
         *
         * @var int|string
         */
        public int|string $numExpectedEndorsements,
        /**
         * Number of chunk endorsements the blocks recorded for this shard.
         *
         * @var int|string
         */
        public int|string $numProducedEndorsements,
        /**
         * @var \Near\JsonRpc\Generated\Models\ShardId
         */
        public \Near\JsonRpc\Generated\Models\ShardId $shardId,
        /** @var array<string, mixed> */
        array $_extra = [],
    ) {
        $this->extra = $_extra;
        \Near\JsonRpc\Models\TypeGuard::assert($this->numExpectedEndorsements, array (
  'format' => 'uint64',
  'minimum' => 0,
  'type' => 'integer',
), 'num_expected_endorsements');
        \Near\JsonRpc\Models\TypeGuard::assert($this->numProducedEndorsements, array (
  'format' => 'uint64',
  'minimum' => 0,
  'type' => 'integer',
), 'num_produced_endorsements');
        \Near\JsonRpc\Models\TypeGuard::assert($this->shardId, array (
  'phpClass' => '\\Near\\JsonRpc\\Generated\\Models\\ShardId',
  'nullable' => false,
), 'shard_id');
    }

    public static function fromValue(mixed $value): self
    {
        if ($value instanceof self) return $value;
        if ($value instanceof \stdClass) return self::fromArray(get_object_vars($value));
        if (!is_array($value) || array_is_list($value)) throw new \InvalidArgumentException('Expected an object value for ShardChunkEndorsementsView.');
        return self::fromArray($value);
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        if (!array_key_exists('shard_id', $data)) throw new \InvalidArgumentException('Missing required field: shard_id');
        if (!array_key_exists('num_produced_endorsements', $data)) throw new \InvalidArgumentException('Missing required field: num_produced_endorsements');
        if (!array_key_exists('num_expected_endorsements', $data)) throw new \InvalidArgumentException('Missing required field: num_expected_endorsements');
        $extra = array_diff_key($data, array (
  'num_expected_endorsements' => true,
  'num_produced_endorsements' => true,
  'shard_id' => true,
));
        return new self(
            numExpectedEndorsements: \Near\JsonRpc\Models\ModelHydrator::hydrate($data['num_expected_endorsements'], array (
  'format' => 'uint64',
  'minimum' => 0,
  'type' => 'integer',
), 'num_expected_endorsements'),
            numProducedEndorsements: \Near\JsonRpc\Models\ModelHydrator::hydrate($data['num_produced_endorsements'], array (
  'format' => 'uint64',
  'minimum' => 0,
  'type' => 'integer',
), 'num_produced_endorsements'),
            shardId: \Near\JsonRpc\Models\ModelHydrator::hydrate($data['shard_id'], array (
  'phpClass' => '\\Near\\JsonRpc\\Generated\\Models\\ShardId',
  'nullable' => false,
), 'shard_id'),
            _extra: $extra
        );
    }

    public static function fromJson(string $json): self
    {
        return self::fromArray(\Near\JsonRpc\Models\ModelHydrator::decodeJsonObject($json));
    }

    private function jsonSerializeValue(): \stdClass
    {
        $data = $this->extra;
        $data['num_expected_endorsements'] = $this->numExpectedEndorsements;
        $data['num_produced_endorsements'] = $this->numProducedEndorsements;
        $data['shard_id'] = $this->shardId;
        return (object) $data;
    }

    public function jsonSerialize(): \stdClass
    {
        $data = $this->jsonSerializeValue();
        \Near\JsonRpc\Models\JsonEncoder::assertNativeEncodingSafe(\Near\JsonRpc\Models\ModelHydrator::normalizeForJson($data, array (
  'properties' => 
  array (
    'num_expected_endorsements' => 
    array (
      'format' => 'uint64',
      'minimum' => 0,
      'type' => 'integer',
    ),
    'num_produced_endorsements' => 
    array (
      'format' => 'uint64',
      'minimum' => 0,
      'type' => 'integer',
    ),
    'shard_id' => 
    array (
      'phpClass' => '\\Near\\JsonRpc\\Generated\\Models\\ShardId',
      'nullable' => false,
    ),
  ),
  'required' => 
  array (
    0 => 'shard_id',
    1 => 'num_produced_endorsements',
    2 => 'num_expected_endorsements',
  ),
  'type' => 'object',
), 'ShardChunkEndorsementsView'));
        return $data;
    }

    public function jsonSerializeForEncoding(): mixed
    {
        return \Near\JsonRpc\Models\ModelHydrator::normalizeForJson($this->jsonSerializeValue(), array (
  'properties' => 
  array (
    'num_expected_endorsements' => 
    array (
      'format' => 'uint64',
      'minimum' => 0,
      'type' => 'integer',
    ),
    'num_produced_endorsements' => 
    array (
      'format' => 'uint64',
      'minimum' => 0,
      'type' => 'integer',
    ),
    'shard_id' => 
    array (
      'phpClass' => '\\Near\\JsonRpc\\Generated\\Models\\ShardId',
      'nullable' => false,
    ),
  ),
  'required' => 
  array (
    0 => 'shard_id',
    1 => 'num_produced_endorsements',
    2 => 'num_expected_endorsements',
  ),
  'type' => 'object',
), 'ShardChunkEndorsementsView');
    }

    public function toJson(): string { return \Near\JsonRpc\Models\JsonEncoder::encode($this); }
}
