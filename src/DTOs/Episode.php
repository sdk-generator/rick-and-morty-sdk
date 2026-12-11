<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class Episode extends \SDKGenerator\Runtime\DTO
{
    public string $air_date;
    public \TypedArray\StringArray $characters;
    public string $created;
    public string $episode;
    public int $id;
    public string $name;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'air_date' => is_string($value) ? $this->air_date = $value : parent::assignMember($name, $value),
            'characters' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->characters = $list : parent::assignMember($name, $value),
            'created' => is_string($value) ? $this->created = $value : parent::assignMember($name, $value),
            'episode' => is_string($value) ? $this->episode = $value : parent::assignMember($name, $value),
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
