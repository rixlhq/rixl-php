<?php

namespace Rixl\Sdk\Organizations\Item\ApiKeys\V1\Item\Rotate;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * An empty body replaces the secret immediately and every earlier secret stops working. overlap_seconds stages the rotation instead: the current secret keeps working until the deadline, and staging again while an overlap is active fails. replace_pending reissues the new secret during an active overlap without moving or extending the previous secret's deadline.rotate_api_key.single_mode // overlap_seconds and replace_pending are mutually exclusive
*/
class RotatePostRequestBody implements Parsable 
{
    /**
     * @var int|null $overlap_seconds Stage the rotation: keep the current secret working for this many seconds (300 to 604800). Rejected while an overlap is already active. Omit to replace the secret immediately.
    */
    private ?int $overlap_seconds = null;
    
    /**
     * @var bool|null $replace_pending During an active overlap, replace the new secret with a fresh one. The previous secret and its deadline are unchanged.
    */
    private ?bool $replace_pending = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RotatePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RotatePostRequestBody {
        return new RotatePostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'overlap_seconds' => fn(ParseNode $n) => $o->setOverlapSeconds($n->getIntegerValue()),
            'replace_pending' => fn(ParseNode $n) => $o->setReplacePending($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the overlap_seconds property value. Stage the rotation: keep the current secret working for this many seconds (300 to 604800). Rejected while an overlap is already active. Omit to replace the secret immediately.
     * @return int|null
    */
    public function getOverlapSeconds(): ?int {
        return $this->overlap_seconds;
    }

    /**
     * Gets the replace_pending property value. During an active overlap, replace the new secret with a fresh one. The previous secret and its deadline are unchanged.
     * @return bool|null
    */
    public function getReplacePending(): ?bool {
        return $this->replace_pending;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('overlap_seconds', $this->getOverlapSeconds());
        $writer->writeBooleanValue('replace_pending', $this->getReplacePending());
    }

    /**
     * Sets the overlap_seconds property value. Stage the rotation: keep the current secret working for this many seconds (300 to 604800). Rejected while an overlap is already active. Omit to replace the secret immediately.
     * @param int|null $value Value to set for the overlap_seconds property.
    */
    public function setOverlapSeconds(?int $value): void {
        $this->overlap_seconds = $value;
    }

    /**
     * Sets the replace_pending property value. During an active overlap, replace the new secret with a fresh one. The previous secret and its deadline are unchanged.
     * @param bool|null $value Value to set for the replace_pending property.
    */
    public function setReplacePending(?bool $value): void {
        $this->replace_pending = $value;
    }

}
