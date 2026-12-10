<?php

namespace Dotbonzaga\PhpUtils;

use stdClass;

class fakeStdClass
{
    public function __construct(
        protected stdClass $data = new stdClass(),
        protected mixed $defaultReturnedData = null
    ) {
    }

    public function __set(string $name, mixed $value)
    {
        $this->data->{$name} = $value;

        return $this;
    }

    public function __get(string $name)
    {
        return $this->data->{$name} ?? $this->defaultReturnedData;
    }

    public function __toString()
    {
        return json_encode($this->data);
    }

    public function __toArray()
    {
        return (array) $this->data;
    }

    public function setDefaultReturnedData(stdClass $defaultReturnedData): fakeStdClass
    {
        $this->defaultReturnedData = $defaultReturnedData;

        return $this;
    }

    public function getInstance(): stdClass
    {
        return $this->data;
    }
}
