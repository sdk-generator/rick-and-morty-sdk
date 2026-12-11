<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class Character extends \SDKGenerator\Runtime\DTO
{
    public string $created;
    public \TypedArray\StringArray $episode;
    public string $gender;
    public int $id;
    public string $image;
    public \RickAndMortySDK\DTOs\Origin $location;
    public string $name;
    public \RickAndMortySDK\DTOs\Origin $origin;
    public string $species;
    public string $status;
    public string $type;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'created' => is_string($value) ? $this->created = $value : parent::assignMember($name, $value),
            'episode' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->episode = $list : parent::assignMember($name, $value),
            'gender' => is_string($value) ? $this->gender = $value : parent::assignMember($name, $value),
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'image' => is_string($value) ? $this->image = $value : parent::assignMember($name, $value),
            'location' => $value instanceof \stdClass ? $this->location = new \RickAndMortySDK\DTOs\Origin($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'origin' => $value instanceof \stdClass ? $this->origin = new \RickAndMortySDK\DTOs\Origin($value) : parent::assignMember($name, $value),
            'species' => is_string($value) ? $this->species = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
