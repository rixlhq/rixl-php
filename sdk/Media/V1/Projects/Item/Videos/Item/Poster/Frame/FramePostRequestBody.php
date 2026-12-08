<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Poster\Frame;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FramePostRequestBody implements Parsable 
{
    /**
     * @var float|null $timestamp_seconds double.finite = true
    */
    private ?float $timestamp_seconds = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FramePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FramePostRequestBody {
        return new FramePostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'timestamp_seconds' => fn(ParseNode $n) => $o->setTimestampSeconds($n->getFloatValue()),
        ];
    }

    /**
     * Gets the timestamp_seconds property value. double.finite = true
     * @return float|null
    */
    public function getTimestampSeconds(): ?float {
        return $this->timestamp_seconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('timestamp_seconds', $this->getTimestampSeconds());
    }

    /**
     * Sets the timestamp_seconds property value. double.finite = true
     * @param float|null $value Value to set for the timestamp_seconds property.
    */
    public function setTimestampSeconds(?float $value): void {
        $this->timestamp_seconds = $value;
    }

}
