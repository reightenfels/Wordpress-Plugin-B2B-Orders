<?php
namespace CrazyB2BOrders\Collections;

class MainCollection extends \ArrayIterator implements \ArrayAccess
{
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (is_null($offset)) {
            $this->append($value);
        } else {
            parent::offsetSet($offset, $value);
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        return parent::offsetExists($offset);
    }

    public function offsetUnset(mixed $offset): void
    {
        parent::offsetUnset($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return parent::offsetGet($offset);
    }
}
?>