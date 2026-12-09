<?php

namespace Rixl\Sdk\Models\Billing\V1;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageMetric implements Parsable 
{
    /**
     * @var DateTime|null $as_of A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $as_of = null;
    
    /**
     * @var string|null $limit The limit property
    */
    private ?string $limit = null;
    
    /**
     * @var string|null $metric storage_bytes or api_requests.
    */
    private ?string $metric = null;
    
    /**
     * @var float|null $percent The percent property
    */
    private ?float $percent = null;
    
    /**
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var string|null $state ok, warning, reached, unknown or unlimited. used is meaningless when unknown.
    */
    private ?string $state = null;
    
    /**
     * @var string|null $used The used property
    */
    private ?string $used = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageMetric
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageMetric {
        return new UsageMetric();
    }

    /**
     * Gets the as_of property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getAsOf(): ?DateTime {
        return $this->as_of;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'as_of' => fn(ParseNode $n) => $o->setAsOf($n->getDateTimeValue()),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getStringValue()),
            'metric' => fn(ParseNode $n) => $o->setMetric($n->getStringValue()),
            'percent' => fn(ParseNode $n) => $o->setPercent($n->getFloatValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'used' => fn(ParseNode $n) => $o->setUsed($n->getStringValue()),
        ];
    }

    /**
     * Gets the limit property value. The limit property
     * @return string|null
    */
    public function getLimit(): ?string {
        return $this->limit;
    }

    /**
     * Gets the metric property value. storage_bytes or api_requests.
     * @return string|null
    */
    public function getMetric(): ?string {
        return $this->metric;
    }

    /**
     * Gets the percent property value. The percent property
     * @return float|null
    */
    public function getPercent(): ?float {
        return $this->percent;
    }

    /**
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the state property value. ok, warning, reached, unknown or unlimited. used is meaningless when unknown.
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the used property value. The used property
     * @return string|null
    */
    public function getUsed(): ?string {
        return $this->used;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('as_of', $this->getAsOf());
        $writer->writeStringValue('limit', $this->getLimit());
        $writer->writeStringValue('metric', $this->getMetric());
        $writer->writeFloatValue('percent', $this->getPercent());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeStringValue('used', $this->getUsed());
    }

    /**
     * Sets the as_of property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the as_of property.
    */
    public function setAsOf(?DateTime $value): void {
        $this->as_of = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param string|null $value Value to set for the limit property.
    */
    public function setLimit(?string $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the metric property value. storage_bytes or api_requests.
     * @param string|null $value Value to set for the metric property.
    */
    public function setMetric(?string $value): void {
        $this->metric = $value;
    }

    /**
     * Sets the percent property value. The percent property
     * @param float|null $value Value to set for the percent property.
    */
    public function setPercent(?float $value): void {
        $this->percent = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the state property value. ok, warning, reached, unknown or unlimited. used is meaningless when unknown.
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the used property value. The used property
     * @param string|null $value Value to set for the used property.
    */
    public function setUsed(?string $value): void {
        $this->used = $value;
    }

}
