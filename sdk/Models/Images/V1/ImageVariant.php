<?php

namespace Rixl\Sdk\Models\Images\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImageVariant implements Parsable 
{
    /**
     * @var bool|null $generated False while the URL generates the variant on first request.
    */
    private ?bool $generated = null;
    
    /**
     * @var int|null $height The height property
    */
    private ?int $height = null;
    
    /**
     * @var int|null $preset Longest-edge preset, 0 for the full-size image.
    */
    private ?int $preset = null;
    
    /**
     * @var string|null $size Encoded bytes, set once generated.
    */
    private ?string $size = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * @var int|null $width Encoded width in pixels.
    */
    private ?int $width = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImageVariant
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImageVariant {
        return new ImageVariant();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'generated' => fn(ParseNode $n) => $o->setGenerated($n->getBooleanValue()),
            'height' => fn(ParseNode $n) => $o->setHeight($n->getIntegerValue()),
            'preset' => fn(ParseNode $n) => $o->setPreset($n->getIntegerValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the generated property value. False while the URL generates the variant on first request.
     * @return bool|null
    */
    public function getGenerated(): ?bool {
        return $this->generated;
    }

    /**
     * Gets the height property value. The height property
     * @return int|null
    */
    public function getHeight(): ?int {
        return $this->height;
    }

    /**
     * Gets the preset property value. Longest-edge preset, 0 for the full-size image.
     * @return int|null
    */
    public function getPreset(): ?int {
        return $this->preset;
    }

    /**
     * Gets the size property value. Encoded bytes, set once generated.
     * @return string|null
    */
    public function getSize(): ?string {
        return $this->size;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Gets the width property value. Encoded width in pixels.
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
        $writer->writeBooleanValue('generated', $this->getGenerated());
        $writer->writeIntegerValue('height', $this->getHeight());
        $writer->writeIntegerValue('preset', $this->getPreset());
        $writer->writeStringValue('size', $this->getSize());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeIntegerValue('width', $this->getWidth());
    }

    /**
     * Sets the generated property value. False while the URL generates the variant on first request.
     * @param bool|null $value Value to set for the generated property.
    */
    public function setGenerated(?bool $value): void {
        $this->generated = $value;
    }

    /**
     * Sets the height property value. The height property
     * @param int|null $value Value to set for the height property.
    */
    public function setHeight(?int $value): void {
        $this->height = $value;
    }

    /**
     * Sets the preset property value. Longest-edge preset, 0 for the full-size image.
     * @param int|null $value Value to set for the preset property.
    */
    public function setPreset(?int $value): void {
        $this->preset = $value;
    }

    /**
     * Sets the size property value. Encoded bytes, set once generated.
     * @param string|null $value Value to set for the size property.
    */
    public function setSize(?string $value): void {
        $this->size = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Sets the width property value. Encoded width in pixels.
     * @param int|null $value Value to set for the width property.
    */
    public function setWidth(?int $value): void {
        $this->width = $value;
    }

}
