<?php

namespace App\Entity;

use App\Enum\SubscriptionTypeEnum;
use App\Repository\SubscriptionTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubscriptionTypeRepository::class)]
class SubscriptionType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $fixed_price = null;

    #[ORM\Column(enumType: SubscriptionTypeEnum::class)]
    private ?SubscriptionTypeEnum $subscription_type = null;

    /**
     * @var Collection<int, Subscription>
     */
    #[ORM\OneToMany(targetEntity: Subscription::class, mappedBy: 'subscriptionType')]
    private Collection $subscriptions;

    public function __construct()
    {
        $this->subscriptions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFixedPrice(): ?float
    {
        return $this->fixed_price;
    }

    public function setFixedPrice(float $fixed_price): static
    {
        $this->fixed_price = $fixed_price;

        return $this;
    }

    public function getSubscriptionType(): ?SubscriptionTypeEnum
    {
        return $this->subscription_type;
    }

    public function setSubscriptionType(SubscriptionTypeEnum $subscription_type): static
    {
        $this->subscription_type = $subscription_type;

        return $this;
    }

    /**
     * @return Collection<int, Subscription>
     */
    public function getSubscriptions(): Collection
    {
        return $this->subscriptions;
    }

    public function addSubscription(Subscription $subscription): static
    {
        if (!$this->subscriptions->contains($subscription)) {
            $this->subscriptions->add($subscription);
            $subscription->setSubscriptionType($this);
        }

        return $this;
    }

    public function removeSubscription(Subscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription)) {
            // set the owning side to null (unless already changed)
            if ($subscription->getSubscriptionType() === $this) {
                $subscription->setSubscriptionType(null);
            }
        }

        return $this;
    }
}
