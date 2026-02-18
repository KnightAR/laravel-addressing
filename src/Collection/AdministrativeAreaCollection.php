<?php

namespace Galahad\LaravelAddressing\Collection;

use Galahad\LaravelAddressing\Entity\Subdivision;

class AdministrativeAreaCollection extends SubdivisionCollection
{
	/**
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea[]
	 */
	#[\Override]
    public function all(): array
	{
		return parent::all();
	}

	/**
	 * @param string $key
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea|null $default
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea|null
	 */
	#[\Override]
    public function get($key, $default = null): ?Subdivision
	{
		return parent::get($key, $default);
	}

	/**
	 * @param callable|null $callback
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea $default
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea|null
	 */
	#[\Override]
    public function last(?callable $callback = null, $default = null): ?Subdivision
	{
		return parent::last($callback, $default);
	}
	
	/**
	 * @param int $count
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea|\Galahad\LaravelAddressing\Entity\AdministrativeArea[]|\Galahad\LaravelAddressing\Collection\AdministrativeAreaCollection|null
	 */
	#[\Override]
    public function pop($count = 1)
	{
		return parent::pop($count);
	}

	/**
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea $value
	 * @param null $key
	 * @return \Galahad\LaravelAddressing\Collection\AdministrativeAreaCollection
	 */
	#[\Override]
    public function prepend($value, $key = null): SubdivisionCollection
	{
		return parent::prepend($value, $key);
	}

	/**
	 * @param string $key
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea|null $default
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea|null
	 */
	#[\Override]
    public function pull($key, $default = null): ?Subdivision
	{
		return parent::pull($key, $default);
	}

	/**
	 * @param string $key
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea $value
	 * @return \Galahad\LaravelAddressing\Collection\AdministrativeAreaCollection
	 */
	#[\Override]
    public function put($key, $value): SubdivisionCollection
	{
		return parent::put($key, $value);
	}

	/**
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea[]
	 */
	#[\Override]
    public function toArray(): array
	{
		return parent::toArray();
	}

	/**
	 * @param string $key
	 * @return \Galahad\LaravelAddressing\Entity\AdministrativeArea|null
	 */
	#[\Override]
    public function offsetGet($key): ?Subdivision
	{
		return parent::offsetGet($key);
	}

	/**
	 * @param string $key
	 * @param \Galahad\LaravelAddressing\Entity\AdministrativeArea $value
	 */
	#[\Override]
    public function offsetSet($key, $value): void
	{
		parent::offsetSet($key, $value);
	}
}
