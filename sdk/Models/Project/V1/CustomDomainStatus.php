<?php

namespace Rixl\Sdk\Models\Project\V1;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomDomainStatus implements Parsable 
{
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var DateTime|null $expires_at A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $expires_at = null;
    
    /**
     * @var DateTime|null $last_checked_at A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $last_checked_at = null;
    
    /**
     * @var CustomDomainState|null $state The state property
    */
    private ?CustomDomainState $state = null;
    
    /**
     * @var string|null $txt_record_name The txt_record_name property
    */
    private ?string $txt_record_name = null;
    
    /**
     * @var string|null $txt_record_value The txt_record_value property
    */
    private ?string $txt_record_value = null;
    
    /**
     * @var DateTime|null $verified_at A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $verified_at = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomDomainStatus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomDomainStatus {
        return new CustomDomainStatus();
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the expires_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expires_at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'expires_at' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'last_checked_at' => fn(ParseNode $n) => $o->setLastCheckedAt($n->getDateTimeValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CustomDomainState::class)),
            'txt_record_name' => fn(ParseNode $n) => $o->setTxtRecordName($n->getStringValue()),
            'txt_record_value' => fn(ParseNode $n) => $o->setTxtRecordValue($n->getStringValue()),
            'verified_at' => fn(ParseNode $n) => $o->setVerifiedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the last_checked_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getLastCheckedAt(): ?DateTime {
        return $this->last_checked_at;
    }

    /**
     * Gets the state property value. The state property
     * @return CustomDomainState|null
    */
    public function getState(): ?CustomDomainState {
        return $this->state;
    }

    /**
     * Gets the txt_record_name property value. The txt_record_name property
     * @return string|null
    */
    public function getTxtRecordName(): ?string {
        return $this->txt_record_name;
    }

    /**
     * Gets the txt_record_value property value. The txt_record_value property
     * @return string|null
    */
    public function getTxtRecordValue(): ?string {
        return $this->txt_record_value;
    }

    /**
     * Gets the verified_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getVerifiedAt(): ?DateTime {
        return $this->verified_at;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('error', $this->getError());
        $writer->writeDateTimeValue('expires_at', $this->getExpiresAt());
        $writer->writeDateTimeValue('last_checked_at', $this->getLastCheckedAt());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('txt_record_name', $this->getTxtRecordName());
        $writer->writeStringValue('txt_record_value', $this->getTxtRecordValue());
        $writer->writeDateTimeValue('verified_at', $this->getVerifiedAt());
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the expires_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the expires_at property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expires_at = $value;
    }

    /**
     * Sets the last_checked_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the last_checked_at property.
    */
    public function setLastCheckedAt(?DateTime $value): void {
        $this->last_checked_at = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param CustomDomainState|null $value Value to set for the state property.
    */
    public function setState(?CustomDomainState $value): void {
        $this->state = $value;
    }

    /**
     * Sets the txt_record_name property value. The txt_record_name property
     * @param string|null $value Value to set for the txt_record_name property.
    */
    public function setTxtRecordName(?string $value): void {
        $this->txt_record_name = $value;
    }

    /**
     * Sets the txt_record_value property value. The txt_record_value property
     * @param string|null $value Value to set for the txt_record_value property.
    */
    public function setTxtRecordValue(?string $value): void {
        $this->txt_record_value = $value;
    }

    /**
     * Sets the verified_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the verified_at property.
    */
    public function setVerifiedAt(?DateTime $value): void {
        $this->verified_at = $value;
    }

}
