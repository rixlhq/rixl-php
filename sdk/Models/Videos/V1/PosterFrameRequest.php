<?php

namespace Rixl\Sdk\Models\Videos\V1;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PosterFrameRequest implements Parsable 
{
    /**
     * @var DateTime|null $created_at A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $created_at = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PosterFrameState|null $state The state property
    */
    private ?PosterFrameState $state = null;
    
    /**
     * @var float|null $timestamp_seconds The timestamp_seconds property
    */
    private ?float $timestamp_seconds = null;
    
    /**
     * @var string|null $video_id The video_id property
    */
    private ?string $video_id = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PosterFrameRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PosterFrameRequest {
        return new PosterFrameRequest();
    }

    /**
     * Gets the created_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->created_at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'created_at' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(PosterFrameState::class)),
            'timestamp_seconds' => fn(ParseNode $n) => $o->setTimestampSeconds($n->getFloatValue()),
            'video_id' => fn(ParseNode $n) => $o->setVideoId($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the state property value. The state property
     * @return PosterFrameState|null
    */
    public function getState(): ?PosterFrameState {
        return $this->state;
    }

    /**
     * Gets the timestamp_seconds property value. The timestamp_seconds property
     * @return float|null
    */
    public function getTimestampSeconds(): ?float {
        return $this->timestamp_seconds;
    }

    /**
     * Gets the video_id property value. The video_id property
     * @return string|null
    */
    public function getVideoId(): ?string {
        return $this->video_id;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('created_at', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeFloatValue('timestamp_seconds', $this->getTimestampSeconds());
        $writer->writeStringValue('video_id', $this->getVideoId());
    }

    /**
     * Sets the created_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the created_at property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->created_at = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param PosterFrameState|null $value Value to set for the state property.
    */
    public function setState(?PosterFrameState $value): void {
        $this->state = $value;
    }

    /**
     * Sets the timestamp_seconds property value. The timestamp_seconds property
     * @param float|null $value Value to set for the timestamp_seconds property.
    */
    public function setTimestampSeconds(?float $value): void {
        $this->timestamp_seconds = $value;
    }

    /**
     * Sets the video_id property value. The video_id property
     * @param string|null $value Value to set for the video_id property.
    */
    public function setVideoId(?string $value): void {
        $this->video_id = $value;
    }

}
