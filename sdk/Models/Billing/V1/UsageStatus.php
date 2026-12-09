<?php

namespace Rixl\Sdk\Models\Billing\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageStatus implements Parsable 
{
    /**
     * @var array<UsageMetric>|null $metrics The metrics property
    */
    private ?array $metrics = null;
    
    /**
     * @var array<UsageNotice>|null $notices The notices property
    */
    private ?array $notices = null;
    
    /**
     * @var string|null $plan_name The plan_name property
    */
    private ?string $plan_name = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageStatus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageStatus {
        return new UsageStatus();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'metrics' => fn(ParseNode $n) => $o->setMetrics($n->getCollectionOfObjectValues([UsageMetric::class, 'createFromDiscriminatorValue'])),
            'notices' => fn(ParseNode $n) => $o->setNotices($n->getCollectionOfObjectValues([UsageNotice::class, 'createFromDiscriminatorValue'])),
            'plan_name' => fn(ParseNode $n) => $o->setPlanName($n->getStringValue()),
        ];
    }

    /**
     * Gets the metrics property value. The metrics property
     * @return array<UsageMetric>|null
    */
    public function getMetrics(): ?array {
        return $this->metrics;
    }

    /**
     * Gets the notices property value. The notices property
     * @return array<UsageNotice>|null
    */
    public function getNotices(): ?array {
        return $this->notices;
    }

    /**
     * Gets the plan_name property value. The plan_name property
     * @return string|null
    */
    public function getPlanName(): ?string {
        return $this->plan_name;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('metrics', $this->getMetrics());
        $writer->writeCollectionOfObjectValues('notices', $this->getNotices());
        $writer->writeStringValue('plan_name', $this->getPlanName());
    }

    /**
     * Sets the metrics property value. The metrics property
     * @param array<UsageMetric>|null $value Value to set for the metrics property.
    */
    public function setMetrics(?array $value): void {
        $this->metrics = $value;
    }

    /**
     * Sets the notices property value. The notices property
     * @param array<UsageNotice>|null $value Value to set for the notices property.
    */
    public function setNotices(?array $value): void {
        $this->notices = $value;
    }

    /**
     * Sets the plan_name property value. The plan_name property
     * @param string|null $value Value to set for the plan_name property.
    */
    public function setPlanName(?string $value): void {
        $this->plan_name = $value;
    }

}
