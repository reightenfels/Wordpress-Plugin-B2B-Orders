<?php
namespace CrazyB2BOrders\Models;

trait CurrencyTrait
{
    private int $ID;
    private string $code;
    private string $title;

    public function getId(): int
    {
        return $this->ID;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getTitle(): string
    {
        return str_replace(['[ru_RU:]', '[:ru_RU]'], '', $this->title);
    }
}

class Currency extends Model
{
    use CurrencyTrait;

    public function __construct(CurrencyBuilder $builder)
    {
        $this->ID = $builder->getId();
        $this->code = $builder->getCode();
        $this->title = $builder->getTitle();
    }

    public static function builder(): CurrencyBuilder
    {
        return new CurrencyBuilder();
    }
}

class CurrencyBuilder
{
    use CurrencyTrait;

    public function setId(int $ID): self
    {
        $this->ID = $ID;
        return $this;
    }

    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function build(): Currency
    {
        return new Currency($this);
    }
}
?>