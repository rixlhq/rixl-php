<?php

namespace Rixl\Sdk\Models\Billing\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PlanEntitlements implements Parsable 
{
    /**
     * @var bool|null $custom_domain The custom_domain property
    */
    private ?bool $custom_domain = null;
    
    /**
     * @var PlanLimits|null $limits The limits property
    */
    private ?PlanLimits $limits = null;
    
    /**
     * @var bool|null $support_cases The support_cases property
    */
    private ?bool $support_cases = null;
    
    /**
     * @var bool|null $support_chat The support_chat property
    */
    private ?bool $support_chat = null;
    
    /**
     * @var bool|null $verified_domain The verified_domain property
    */
    private ?bool $verified_domain = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanEntitlements
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanEntitlements {
        return new PlanEntitlements();
    }

    /**
     * Gets the custom_domain property value. The custom_domain property
     * @return bool|null
    */
    public function getCustomDomain(): ?bool {
        return $this->custom_domain;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'custom_domain' => fn(ParseNode $n) => $o->setCustomDomain($n->getBooleanValue()),
            'limits' => fn(ParseNode $n) => $o->setLimits($n->getObjectValue([PlanLimits::class, 'createFromDiscriminatorValue'])),
            'support_cases' => fn(ParseNode $n) => $o->setSupportCases($n->getBooleanValue()),
            'support_chat' => fn(ParseNode $n) => $o->setSupportChat($n->getBooleanValue()),
            'verified_domain' => fn(ParseNode $n) => $o->setVerifiedDomain($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the limits property value. The limits property
     * @return PlanLimits|null
    */
    public function getLimits(): ?PlanLimits {
        return $this->limits;
    }

    /**
     * Gets the support_cases property value. The support_cases property
     * @return bool|null
    */
    public function getSupportCases(): ?bool {
        return $this->support_cases;
    }

    /**
     * Gets the support_chat property value. The support_chat property
     * @return bool|null
    */
    public function getSupportChat(): ?bool {
        return $this->support_chat;
    }

    /**
     * Gets the verified_domain property value. The verified_domain property
     * @return bool|null
    */
    public function getVerifiedDomain(): ?bool {
        return $this->verified_domain;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('custom_domain', $this->getCustomDomain());
        $writer->writeObjectValue('limits', $this->getLimits());
        $writer->writeBooleanValue('support_cases', $this->getSupportCases());
        $writer->writeBooleanValue('support_chat', $this->getSupportChat());
        $writer->writeBooleanValue('verified_domain', $this->getVerifiedDomain());
    }

    /**
     * Sets the custom_domain property value. The custom_domain property
     * @param bool|null $value Value to set for the custom_domain property.
    */
    public function setCustomDomain(?bool $value): void {
        $this->custom_domain = $value;
    }

    /**
     * Sets the limits property value. The limits property
     * @param PlanLimits|null $value Value to set for the limits property.
    */
    public function setLimits(?PlanLimits $value): void {
        $this->limits = $value;
    }

    /**
     * Sets the support_cases property value. The support_cases property
     * @param bool|null $value Value to set for the support_cases property.
    */
    public function setSupportCases(?bool $value): void {
        $this->support_cases = $value;
    }

    /**
     * Sets the support_chat property value. The support_chat property
     * @param bool|null $value Value to set for the support_chat property.
    */
    public function setSupportChat(?bool $value): void {
        $this->support_chat = $value;
    }

    /**
     * Sets the verified_domain property value. The verified_domain property
     * @param bool|null $value Value to set for the verified_domain property.
    */
    public function setVerifiedDomain(?bool $value): void {
        $this->verified_domain = $value;
    }

}
