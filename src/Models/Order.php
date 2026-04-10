<?php
namespace CrazyB2BOrders\Models;

trait OrderTrait
{
    private int $ID;
    private string $title;
    private string $country;
    private string $companyName;
    private int $uniqueCompanyNumber;
    private string $activityType;
    private string $paymentPurpose;
    private string $senderBank;
    private string $phone;
    private string $telegram;
    private string $email;
    private ?int $attachmentId = null;
    private string $status;
    private string $statusChangeDatetime;
    private string $createdAt = '';
    private float $amountGive = 0;
    private ?Currency $currencyGive = null;
    private float $amountReceived = 0;
    private ?Currency $currencyReceived = null;
    private string $bankAccount = '';

    public function getId(): int
    {
        return $this->ID;
    }

    public function getTitle(): string
    {
        return  $this->title;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function getCompanyName(): string
    {
        return $this->companyName;
    }

    public function getUniqueCompanyNumber(): int
    {
        return $this->uniqueCompanyNumber;
    }

    public function getActivityType(): string
    {
        return $this->activityType;
    }

    public function getPaymentPurpose(): string
    {
        return $this->paymentPurpose;
    }

    public function getSenderBank(): string
    {
        return $this->senderBank;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getTelegram(): string
    {
        return $this->telegram;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAttachmentId(): ?int
    {
        return $this->attachmentId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStatusChangeDatetime(): string
    {
        return $this->statusChangeDatetime;
    } 

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getAmountGive(): float
    {
        return $this->amountGive;
    }

    public function getCurrencyGive(): ?Currency
    {
        return $this->currencyGive;
    }

    public function getAmountReceived(): float
    {
        return $this->amountReceived;
    }

    public function getCurrencyReceived(): ?Currency
    {
        return $this->currencyReceived;
    }

    public function getBankAccount(): string
    {
        return $this->bankAccount;
    }

    public function getHalfHiddenBankAccount(): string
    {
        $account = $this->bankAccount;

        if (mb_strlen($account) >= 10) {
            $firstFourSymbols = mb_substr($account, 0, 4);
            $lastFourSymbols = mb_substr($account, -4);

            return $firstFourSymbols . ' *** ' . $lastFourSymbols;
        }

        else if (mb_strlen($account) >= 6) {
            $firstTwoSymbols = mb_substr($account, 0, 4);
            $lastTwoSymbols = mb_substr($account, -4);

            return $firstTwoSymbols . ' *** ' . $lastTwoSymbols;
        }

        else {
            return $account;
        }
    }
}

class Order extends Model
{
    use OrderTrait;

    public function __construct(OrderBuilder $builder)
    {
        $this->ID = $builder->getID();
        $this->title = $builder->getTitle();
        $this->country = $builder->getCountry();
        $this->companyName = $builder->getCompanyName();
        $this->uniqueCompanyNumber = $builder->getUniqueCompanyNumber();
        $this->activityType = $builder->getActivityType();
        $this->paymentPurpose = $builder->getPaymentPurpose();
        $this->senderBank = $builder->getSenderBank();
        $this->phone = $builder->getPhone();
        $this->telegram = $builder->getTelegram();
        $this->email = $builder->getEmail();
        $this->attachmentId = $builder->getAttachmentId();
        $this->status = $builder->getStatus();
        $this->statusChangeDatetime = $builder->getStatusChangeDatetime();
        $this->createdAt = $builder->getCreatedAt();
        $this->amountGive = $builder->getAmountGive();
        $this->currencyGive = $builder->getCurrencyGive();
        $this->amountReceived = $builder->getAmountReceived();
        $this->currencyReceived = $builder->getCurrencyReceived();
        $this->bankAccount = $builder->getBankAccount();
    }

    public function setId(int $ID): void
    {
        $this->ID = $ID;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public static function builder(): OrderBuilder
    {
        return new OrderBuilder();
    }
}

class OrderBuilder
{
    use OrderTrait;

    public function setId(int $ID): self
    {
        $this->ID = $ID;
        return $this;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;
        return $this;
    }

    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;
        return $this;
    }

    public function setUniqueCompanyNumber(string $uniqueCompanyNumber): self
    {
        $this->uniqueCompanyNumber = $uniqueCompanyNumber;
        return $this;
    }

    public function setActivityType(string $activityType): self
    {
        $this->activityType = $activityType;
        return $this;
    }

    public function setPaymentPurpose(string $paymentPurpose): self
    {
        $this->paymentPurpose = $paymentPurpose;
        return $this;
    }

    public function setSenderBank(string $senderBank): self
    {
        $this->senderBank = $senderBank;
        return $this;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function setTelegram(string $telegram): self
    {
        $this->telegram = $telegram;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setAttachmentId(?int $attachmentId): self
    {
        $this->attachmentId = $attachmentId;
        return $this;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function setStatusChangeDatetime(string $datetime): self
    {
        $this->statusChangeDatetime = $datetime;
        return $this;
    }

    public function setCreatedAt(string $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function setAmountGive(float $amountGive): self
    {
        $this->amountGive = $amountGive;
        return $this;
    }

    public function setCurrencyGive(?Currency $currencyGive): self
    {
        $this->currencyGive = $currencyGive;
        return $this;
    }

    public function setAmountReceived(float $amountReceived): self
    {
        $this->amountReceived = $amountReceived;
        return $this;
    }

    public function setCurrencyReceived(?Currency $currencyReceived): self
    {
        $this->currencyReceived = $currencyReceived;
        return $this;
    }

    public function setBankAccount(string $bankAccount): self
    {
        $this->bankAccount = $bankAccount;
        return $this;
    }

    public function build(): Order
    {
        return new Order($this);
    }
}
?>