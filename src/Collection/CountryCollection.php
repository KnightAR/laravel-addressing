<?php

namespace Galahad\LaravelAddressing\Collection;

use Galahad\LaravelAddressing\Entity\Country;
use Illuminate\Support\Collection;

class CountryCollection extends Collection
{
	/**
	 * @return \Galahad\LaravelAddressing\Entity\Country[]
	 */
	#[\Override]
    public function all(): array
	{
		return parent::all();
	}

	#[\Override]
    public function get($key, $default = null): ?Country
	{
		return parent::get($key, $default);
	}

	#[\Override]
    public function keys(): Collection
	{
		return new Collection(array_keys($this->items));
	}

	#[\Override]
    public function last(?callable $callback = null, $default = null): ?Country
	{
		return parent::last($callback, $default);
	}
	
	/**
	 * @param int $count
	 * @return \Galahad\LaravelAddressing\Entity\Country|\Galahad\LaravelAddressing\Entity\Country[]|\Galahad\LaravelAddressing\Collection\CountryCollection|null
	 */
	#[\Override]
    public function pop($count = 1)
	{
		return parent::pop($count);
	}

	/**
	 * @param \Galahad\LaravelAddressing\Entity\Country $value
	 * @param null $key
	 * @return \Galahad\LaravelAddressing\Collection\CountryCollection
	 */
	#[\Override]
    public function prepend($value, $key = null): self
	{
		return parent::prepend($value, $key);
	}

	#[\Override]
    public function pull($key, $default = null): ?Country
	{
		return parent::pull($key, $default);
	}

	/**
	 * @param mixed $key
	 * @param Country $value
	 * @return \Galahad\LaravelAddressing\Collection\CountryCollection
	 */
	#[\Override]
    public function put($key, $value): self
	{
		return parent::put($key, $value);
	}

	/**
	 * @return \Galahad\LaravelAddressing\Entity\Country[]
	 */
	#[\Override]
    public function toArray(): array
	{
		return parent::toArray();
	}

	public function toSelectArray(): array
	{
		return $this->mapWithKeys(static fn(Country $country) => [$country->getCountryCode() => $country->getName()])->toArray();
	}

	#[\Override]
    public function offsetGet($key): ?Country
	{
		return parent::offsetGet($key);
	}

	/**
	 * @param mixed $key
	 * @param \Galahad\LaravelAddressing\Entity\Country $value
	 */
	#[\Override]
    public function offsetSet($key, $value): void
	{
		parent::offsetSet($key, $value);
	}
}
