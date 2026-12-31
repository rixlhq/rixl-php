<?php

namespace Rixl\Sdk\Models\Videos\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Rixl\Sdk\Models\Common\V1\File;
use Rixl\Sdk\Models\Common\V1\Visibility;
use Rixl\Sdk\Models\Images\V1\Image;

class Video implements Parsable 
{
    /**
     * @var int|null $bitrate The bitrate property
    */
    private ?int $bitrate = null;
    
    /**
     * @var string|null $codec The codec property
    */
    private ?string $codec = null;
    
    /**
     * @var string|null $dash_url The dash_url property
    */
    private ?string $dash_url = null;
    
    /**
     * @var string|null $duration A signed duration in seconds, with up to nine fractional digits and an `s` suffix (for example, `3s` or `-0.001s`).
    */
    private ?string $duration = null;
    
    /**
     * @var File|null $file file.url is the HLS master; dash_url is the DASH manifest over the same segments.
    */
    private ?File $file = null;
    
    /**
     * @var string|null $framerate The framerate property
    */
    private ?string $framerate = null;
    
    /**
     * @var bool|null $hdr The hdr property
    */
    private ?bool $hdr = null;
    
    /**
     * @var int|null $height The height property
    */
    private ?int $height = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $output_codec width, height and codec describe the uploaded file; the output fields describe the best processed quality, set once it is ready.
    */
    private ?string $output_codec = null;
    
    /**
     * @var int|null $output_height The output_height property
    */
    private ?int $output_height = null;
    
    /**
     * @var int|null $output_width The output_width property
    */
    private ?int $output_width = null;
    
    /**
     * @var Image|null $poster The poster property
    */
    private ?Image $poster = null;
    
    /**
     * @var Visibility|null $visibility The visibility property
    */
    private ?Visibility $visibility = null;
    
    /**
     * @var int|null $width The width property
    */
    private ?int $width = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Video
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Video {
        return new Video();
    }

    /**
     * Gets the bitrate property value. The bitrate property
     * @return int|null
    */
    public function getBitrate(): ?int {
        return $this->bitrate;
    }

    /**
     * Gets the codec property value. The codec property
     * @return string|null
    */
    public function getCodec(): ?string {
        return $this->codec;
    }

    /**
     * Gets the dash_url property value. The dash_url property
     * @return string|null
    */
    public function getDashUrl(): ?string {
        return $this->dash_url;
    }

    /**
     * Gets the duration property value. A signed duration in seconds, with up to nine fractional digits and an `s` suffix (for example, `3s` or `-0.001s`).
     * @return string|null
    */
    public function getDuration(): ?string {
        return $this->duration;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bitrate' => fn(ParseNode $n) => $o->setBitrate($n->getIntegerValue()),
            'codec' => fn(ParseNode $n) => $o->setCodec($n->getStringValue()),
            'dash_url' => fn(ParseNode $n) => $o->setDashUrl($n->getStringValue()),
            'duration' => fn(ParseNode $n) => $o->setDuration($n->getStringValue()),
            'file' => fn(ParseNode $n) => $o->setFile($n->getObjectValue([File::class, 'createFromDiscriminatorValue'])),
            'framerate' => fn(ParseNode $n) => $o->setFramerate($n->getStringValue()),
            'hdr' => fn(ParseNode $n) => $o->setHdr($n->getBooleanValue()),
            'height' => fn(ParseNode $n) => $o->setHeight($n->getIntegerValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'output_codec' => fn(ParseNode $n) => $o->setOutputCodec($n->getStringValue()),
            'output_height' => fn(ParseNode $n) => $o->setOutputHeight($n->getIntegerValue()),
            'output_width' => fn(ParseNode $n) => $o->setOutputWidth($n->getIntegerValue()),
            'poster' => fn(ParseNode $n) => $o->setPoster($n->getObjectValue([Image::class, 'createFromDiscriminatorValue'])),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(Visibility::class)),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the file property value. file.url is the HLS master; dash_url is the DASH manifest over the same segments.
     * @return File|null
    */
    public function getFile(): ?File {
        return $this->file;
    }

    /**
     * Gets the framerate property value. The framerate property
     * @return string|null
    */
    public function getFramerate(): ?string {
        return $this->framerate;
    }

    /**
     * Gets the hdr property value. The hdr property
     * @return bool|null
    */
    public function getHdr(): ?bool {
        return $this->hdr;
    }

    /**
     * Gets the height property value. The height property
     * @return int|null
    */
    public function getHeight(): ?int {
        return $this->height;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the output_codec property value. width, height and codec describe the uploaded file; the output fields describe the best processed quality, set once it is ready.
     * @return string|null
    */
    public function getOutputCodec(): ?string {
        return $this->output_codec;
    }

    /**
     * Gets the output_height property value. The output_height property
     * @return int|null
    */
    public function getOutputHeight(): ?int {
        return $this->output_height;
    }

    /**
     * Gets the output_width property value. The output_width property
     * @return int|null
    */
    public function getOutputWidth(): ?int {
        return $this->output_width;
    }

    /**
     * Gets the poster property value. The poster property
     * @return Image|null
    */
    public function getPoster(): ?Image {
        return $this->poster;
    }

    /**
     * Gets the visibility property value. The visibility property
     * @return Visibility|null
    */
    public function getVisibility(): ?Visibility {
        return $this->visibility;
    }

    /**
     * Gets the width property value. The width property
     * @return int|null
    */
    public function getWidth(): ?int {
        return $this->width;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('bitrate', $this->getBitrate());
        $writer->writeStringValue('codec', $this->getCodec());
        $writer->writeStringValue('dash_url', $this->getDashUrl());
        $writer->writeStringValue('duration', $this->getDuration());
        $writer->writeObjectValue('file', $this->getFile());
        $writer->writeStringValue('framerate', $this->getFramerate());
        $writer->writeBooleanValue('hdr', $this->getHdr());
        $writer->writeIntegerValue('height', $this->getHeight());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('output_codec', $this->getOutputCodec());
        $writer->writeIntegerValue('output_height', $this->getOutputHeight());
        $writer->writeIntegerValue('output_width', $this->getOutputWidth());
        $writer->writeObjectValue('poster', $this->getPoster());
        $writer->writeEnumValue('visibility', $this->getVisibility());
        $writer->writeIntegerValue('width', $this->getWidth());
    }

    /**
     * Sets the bitrate property value. The bitrate property
     * @param int|null $value Value to set for the bitrate property.
    */
    public function setBitrate(?int $value): void {
        $this->bitrate = $value;
    }

    /**
     * Sets the codec property value. The codec property
     * @param string|null $value Value to set for the codec property.
    */
    public function setCodec(?string $value): void {
        $this->codec = $value;
    }

    /**
     * Sets the dash_url property value. The dash_url property
     * @param string|null $value Value to set for the dash_url property.
    */
    public function setDashUrl(?string $value): void {
        $this->dash_url = $value;
    }

    /**
     * Sets the duration property value. A signed duration in seconds, with up to nine fractional digits and an `s` suffix (for example, `3s` or `-0.001s`).
     * @param string|null $value Value to set for the duration property.
    */
    public function setDuration(?string $value): void {
        $this->duration = $value;
    }

    /**
     * Sets the file property value. file.url is the HLS master; dash_url is the DASH manifest over the same segments.
     * @param File|null $value Value to set for the file property.
    */
    public function setFile(?File $value): void {
        $this->file = $value;
    }

    /**
     * Sets the framerate property value. The framerate property
     * @param string|null $value Value to set for the framerate property.
    */
    public function setFramerate(?string $value): void {
        $this->framerate = $value;
    }

    /**
     * Sets the hdr property value. The hdr property
     * @param bool|null $value Value to set for the hdr property.
    */
    public function setHdr(?bool $value): void {
        $this->hdr = $value;
    }

    /**
     * Sets the height property value. The height property
     * @param int|null $value Value to set for the height property.
    */
    public function setHeight(?int $value): void {
        $this->height = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the output_codec property value. width, height and codec describe the uploaded file; the output fields describe the best processed quality, set once it is ready.
     * @param string|null $value Value to set for the output_codec property.
    */
    public function setOutputCodec(?string $value): void {
        $this->output_codec = $value;
    }

    /**
     * Sets the output_height property value. The output_height property
     * @param int|null $value Value to set for the output_height property.
    */
    public function setOutputHeight(?int $value): void {
        $this->output_height = $value;
    }

    /**
     * Sets the output_width property value. The output_width property
     * @param int|null $value Value to set for the output_width property.
    */
    public function setOutputWidth(?int $value): void {
        $this->output_width = $value;
    }

    /**
     * Sets the poster property value. The poster property
     * @param Image|null $value Value to set for the poster property.
    */
    public function setPoster(?Image $value): void {
        $this->poster = $value;
    }

    /**
     * Sets the visibility property value. The visibility property
     * @param Visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?Visibility $value): void {
        $this->visibility = $value;
    }

    /**
     * Sets the width property value. The width property
     * @param int|null $value Value to set for the width property.
    */
    public function setWidth(?int $value): void {
        $this->width = $value;
    }

}
