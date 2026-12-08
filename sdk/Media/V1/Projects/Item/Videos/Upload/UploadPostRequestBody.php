<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Upload;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Rixl\Sdk\Models\Common\V1\VideoQuality;

class UploadPostRequestBody implements Parsable 
{
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $org_id The org_id property
    */
    private ?string $org_id = null;
    
    /**
     * @var string|null $poster_size Exact byte size of the poster image. When set, the poster upload URL only accepts a body of this length. Posters are limited to 50 MiB; larger values are rejected with INVALID_ARGUMENT.
    */
    private ?string $poster_size = null;
    
    /**
     * @var string|null $size Exact byte size of the video. When set, the upload URL only accepts a body of this length. Videos are limited to 5,000,000,000 bytes; larger values are rejected with INVALID_ARGUMENT, and stored objects over the limit are deleted and the upload marked failed.
    */
    private ?string $size = null;
    
    /**
     * @var VideoQuality|null $video_quality The video_quality property
    */
    private ?VideoQuality $video_quality = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UploadPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UploadPostRequestBody {
        return new UploadPostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'org_id' => fn(ParseNode $n) => $o->setOrgId($n->getStringValue()),
            'poster_size' => fn(ParseNode $n) => $o->setPosterSize($n->getStringValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getStringValue()),
            'video_quality' => fn(ParseNode $n) => $o->setVideoQuality($n->getEnumValue(VideoQuality::class)),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the org_id property value. The org_id property
     * @return string|null
    */
    public function getOrgId(): ?string {
        return $this->org_id;
    }

    /**
     * Gets the poster_size property value. Exact byte size of the poster image. When set, the poster upload URL only accepts a body of this length. Posters are limited to 50 MiB; larger values are rejected with INVALID_ARGUMENT.
     * @return string|null
    */
    public function getPosterSize(): ?string {
        return $this->poster_size;
    }

    /**
     * Gets the size property value. Exact byte size of the video. When set, the upload URL only accepts a body of this length. Videos are limited to 5,000,000,000 bytes; larger values are rejected with INVALID_ARGUMENT, and stored objects over the limit are deleted and the upload marked failed.
     * @return string|null
    */
    public function getSize(): ?string {
        return $this->size;
    }

    /**
     * Gets the video_quality property value. The video_quality property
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
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('org_id', $this->getOrgId());
        $writer->writeStringValue('poster_size', $this->getPosterSize());
        $writer->writeStringValue('size', $this->getSize());
        $writer->writeEnumValue('video_quality', $this->getVideoQuality());
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the org_id property value. The org_id property
     * @param string|null $value Value to set for the org_id property.
    */
    public function setOrgId(?string $value): void {
        $this->org_id = $value;
    }

    /**
     * Sets the poster_size property value. Exact byte size of the poster image. When set, the poster upload URL only accepts a body of this length. Posters are limited to 50 MiB; larger values are rejected with INVALID_ARGUMENT.
     * @param string|null $value Value to set for the poster_size property.
    */
    public function setPosterSize(?string $value): void {
        $this->poster_size = $value;
    }

    /**
     * Sets the size property value. Exact byte size of the video. When set, the upload URL only accepts a body of this length. Videos are limited to 5,000,000,000 bytes; larger values are rejected with INVALID_ARGUMENT, and stored objects over the limit are deleted and the upload marked failed.
     * @param string|null $value Value to set for the size property.
    */
    public function setSize(?string $value): void {
        $this->size = $value;
    }

    /**
     * Sets the video_quality property value. The video_quality property
     * @param VideoQuality|null $value Value to set for the video_quality property.
    */
    public function setVideoQuality(?VideoQuality $value): void {
        $this->video_quality = $value;
    }

}
