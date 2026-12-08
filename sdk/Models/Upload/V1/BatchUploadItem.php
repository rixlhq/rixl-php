<?php

namespace Rixl\Sdk\Models\Upload\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Rixl\Sdk\Models\Common\V1\VideoQuality;

class BatchUploadItem implements Parsable 
{
    /**
     * @var string|null $client_ref Echoed back on the result so a client can match items to its own records.
    */
    private ?string $client_ref = null;
    
    /**
     * @var UploadKind|null $kind The kind property
    */
    private ?UploadKind $kind = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var VideoQuality|null $video_quality Only used for videos; unset falls back to the project default.
    */
    private ?VideoQuality $video_quality = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BatchUploadItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BatchUploadItem {
        return new BatchUploadItem();
    }

    /**
     * Gets the client_ref property value. Echoed back on the result so a client can match items to its own records.
     * @return string|null
    */
    public function getClientRef(): ?string {
        return $this->client_ref;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'client_ref' => fn(ParseNode $n) => $o->setClientRef($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(UploadKind::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'video_quality' => fn(ParseNode $n) => $o->setVideoQuality($n->getEnumValue(VideoQuality::class)),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return UploadKind|null
    */
    public function getKind(): ?UploadKind {
        return $this->kind;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the video_quality property value. Only used for videos; unset falls back to the project default.
     * @return VideoQuality|null
    */
    public function getVideoQuality(): ?VideoQuality {
        return $this->video_quality;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('client_ref', $this->getClientRef());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('video_quality', $this->getVideoQuality());
    }

    /**
     * Sets the client_ref property value. Echoed back on the result so a client can match items to its own records.
     * @param string|null $value Value to set for the client_ref property.
    */
    public function setClientRef(?string $value): void {
        $this->client_ref = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param UploadKind|null $value Value to set for the kind property.
    */
    public function setKind(?UploadKind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the video_quality property value. Only used for videos; unset falls back to the project default.
     * @param VideoQuality|null $value Value to set for the video_quality property.
    */
    public function setVideoQuality(?VideoQuality $value): void {
        $this->video_quality = $value;
    }

}
